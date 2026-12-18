<?php
    namespace App;

    class CallPhoto {

        //map voor foto's op de server
        private const UPLOAD_DIR = __DIR__ . '/../../uploads/calls/';

        //pad dat in de database wordt opgeslagen
        private const PUBLIC_PATH = 'uploads/calls/';

        private const MAX_SIZE = 5 * 1024 * 1024; // 5 MB

        private const ALLOWED_TYPES = [
            'image/jpeg' => 'jpg', 
            'image/png' => 'png', 
            'image/webp' => 'webp'
        ];

        //VARIABLES
        private ?int $id = null;
        private int $callId;
        private int $userId;
        private ?string $filePath = null;
        private ?string $uploadedAt = null;

        //GETTERS & SETTERS
        public function getId(): ?int {
            return $this->id;
        }

        public function getCallId(): int {
            return $this->callId;
        }

        public function getUserId(): int {
            return $this->userId;
        }

        public function getFilePath(): ?string {
            return $this->filePath;
        }

        public function getUploadedAt(): ?string {
            return $this->uploadedAt;
        }

        public function setCallId(int $callId){
            if($callId < 1){
                throw new \InvalidArgumentException("Ongeldige oproep.");
            }
        
            $this->callId = $callId;
        }

        public function setUserId(int $userId){
            if($userId < 1){
                throw new \InvalidArgumentException("Ongeldige gebruiker.");
            }
        
            $this->userId = $userId;
        }

        //FUNCTIONS

        public function upload(array $file): int {
            if($this->id !== null){
                throw new \Exception("Foto is al opgeladen.");
            }

            $call = Call::getById($this->callId);
            if($call === null){
                throw new \Exception("Deze oproep bestaat niet.");
            }

            if($call->getStatusId() === Call::STATUS_GEANNULEERD){
                throw new \Exception("Je kan geen foto's toevoegen aan een geannuleerde oproep.");
            }

            if(!self::userMayUpload($this->callId, $this->userId)){
                throw new \Exception("Je kan enkel foto's toevoegen aan je eigen oproep.");
            }

            //juiste size en type controleren
            $extension = self::validateFile($file);

            //map aanmaken indien deze nog niet bestaat
            if(!is_dir(self::UPLOAD_DIR) && !mkdir(self::UPLOAD_DIR, 0775, true)){
                throw new \Exception("De map voor foto's kon niet worden aangemaakt.");
            }

            //unieke bestandsnaam genereren
            $fileName = 'call' . $this->callId . '_' . uniqid() . '.' . $extension;

            if(!move_uploaded_file($file['tmp_name'], self::UPLOAD_DIR . $fileName)){
                throw new \Exception("De foto kon niet worden geüpload.");
            }

            $conn = Db::getConnection();

            try{
                $stmt = $conn->prepare(
                    "INSERT INTO call_photos (
                    fk_call_id, 
                    fk_user_id, 
                    file_path, 
                    uploaded_at) 
                    VALUES (:call_id, :user_id, :file_path, :uploadedAt)"
                );
                $stmt->bindValue(':call_id', $this->callId);
                $stmt->bindValue(':user_id', $this->userId);
                $stmt->bindValue(':file_path', self::PUBLIC_PATH . $fileName);
                $stmt->bindValue(':uploadedAt', date('Y-m-d H:i:s'));
                $stmt->execute();
            } catch(\Throwable $e){
                //als er iets misgaat, verwijder het bestand
                unlink(self::UPLOAD_DIR . $fileName);
                throw $e;
            }

            $this->id = (int)$conn->lastInsertId();
            $this->filePath = self::PUBLIC_PATH . $fileName;
            $this->uploadedAt = date('Y-m-d H:i:s');

            return $this->id;
        }

        //alle foto's van een oproep ophalen
        public static function getByCall(int $callId): array {
            $conn = Db::getConnection();
            $stmt = $conn->prepare(
                "SELECT * FROM call_photos 
                WHERE fk_call_id = :call_id
                ORDER BY uploaded_at ASC, id ASC"
            );
            $stmt->bindValue(':call_id', $callId);
            $stmt->execute();
            
            $photos = [];
            while($row = $stmt->fetch(\PDO::FETCH_ASSOC)){
                $photos[] = self::fromRow($row);
            }
            return $photos;
        }

        //HULPFUNCTIES

        private static function validateFile(array $file): string {
            if(!isset($file['error'], $file['tmp_name'], $file['size']) || is_array($file['error'])){
                throw new \InvalidArgumentException("Kies één foto om op te laden.");
            }

            if($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE){
                throw new \InvalidArgumentException("De foto is te groot. Maximaal 5 MB.");
            }

            if($file['error'] === UPLOAD_ERR_NO_FILE){
                throw new \InvalidArgumentException("Kies een foto om op te laden.");
            }

            if($file['error'] !== UPLOAD_ERR_OK){
                throw new \RuntimeException("Er ging iets mis bij het opladen. Probeer opnieuw.");
            }

            if($file['size'] > self::MAX_SIZE){
                throw new \InvalidArgumentException("De foto is te groot. Maximaal 5 MB.");
            }

            //het echte type van het bestand controleren, niet de naam (die kan iedereen aanpassen)
            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $mimeType = $finfo->file($file['tmp_name']);

            if(!isset(self::ALLOWED_TYPES[$mimeType])){
                throw new \InvalidArgumentException("Enkel jpg, png of webp is toegelaten.");
            }

            return self::ALLOWED_TYPES[$mimeType];
        }

        private static function userMayUpload(int $callId, int $userId): bool {
            $conn = Db::getConnection();
            $stmt = $conn->prepare(
                "SELECT
                    (SELECT COUNT(*) 
                    FROM calls c
                    JOIN memberships m ON c.fk_membership_id = m.id
                    JOIN vehicles v ON m.fk_vehicle_id = v.id
                    JOIN customers cu ON v.fk_customer_id = cu.id
                    WHERE c.id = :call_id1 
                    AND cu.fk_user_id = :user_id1)
                 +
                    (SELECT COUNT(*)
                    FROM calls_assignments ca
                    JOIN mechanics me ON ca.fk_mechanic_id = me.id
                    WHERE ca.fk_call_id = :call_id2 
                    AND me.fk_user_id = :user_id2
                    AND ca.is_no_show = FALSE)"
            );
            $stmt->bindValue(':call_id1', $callId);
            $stmt->bindValue(':user_id1', $userId);
            $stmt->bindValue(':call_id2', $callId);
            $stmt->bindValue(':user_id2', $userId);
            $stmt->execute();
            return (int)$stmt->fetchColumn() > 0;
        }


        private static function fromRow(array $row): self {
            $photo = new CallPhoto();
            $photo->id = (int)$row['id'];
            $photo->callId = (int)$row['fk_call_id'];
            $photo->userId = (int)$row['fk_user_id'];
            $photo->filePath = $row['file_path'];
            $photo->uploadedAt = $row['uploaded_at'];
            return $photo;
        }   
    }