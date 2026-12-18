<?php
    namespace App;

    class Call {
        //call statusen
        public const STATUS_OPEN            = 1;
        public const STATUS_IN_BEHANDELING  = 2;
        public const STATUS_TER_PLAATSE     = 3;
        public const STATUS_AFGESLOTEN      = 4;
        public const STATUS_GEANNULEERD     = 5;

        //welke status komt na welke status
        private const STATUS_FLOW = [
            self::STATUS_OPEN => [self::STATUS_IN_BEHANDELING, self::STATUS_GEANNULEERD],
            self::STATUS_IN_BEHANDELING => [self::STATUS_TER_PLAATSE, self::STATUS_GEANNULEERD, self::STATUS_OPEN],
            self::STATUS_TER_PLAATSE => [self::STATUS_AFGESLOTEN],
            self::STATUS_AFGESLOTEN => [],
            self::STATUS_GEANNULEERD => []
        ];

        //VARIABLES
        private ?int $id = null;
        private int $membershipId;
        private int $categoryId;
        private int $statusId = self::STATUS_OPEN;
        private int $urgencyId;
        private ?float $latitude = null;
        private ?float $longitude = null;
        private ?string $address = null;
        private ?string $description = null;
        private ?string $closingNote = null;
        private ?string $createdAt = null;

        //GETTERS
        public function getId(): ?int
        {
            return $this->id;
        }

        public function getMembershipId(): int
        {
            return $this->membershipId;
        }

        public function getCategoryId() :int
        {
            return $this->categoryId;
        }

        public function getStatusId(): int
        {
            return $this->statusId;
        }

        public function getUrgencyId(): int
        {
            return $this->urgencyId;
        }

        public function getLatitude(): ?float
        {
            return $this->latitude;
        }

        public function getLongitude(): ?float
        {
            return $this->longitude;
        }

        public function getAddress(): ?string
        {
            return $this->address;
        }

        public function getDescription(): ?string
        {
            return $this->description;
        }

        public function getClosingNote(): ?string
        {
            return $this->closingNote;
        }

        public function getCreatedAt(): ?string
        {
            return $this->createdAt;
        }

        //SETTERS
        public function setMembershipId(int $membershipId)
        {
            $this->membershipId = $membershipId;
        }

        public function setCategoryId(int $categoryId)
        {
            $this->categoryId = $categoryId;
        }

        // public function setStatusId(int $statusId)
        // {
        //     $this->statusId = $statusId;
        // }

        public function setUrgencyId(int $urgencyId)
        {
            $this->urgencyId = $urgencyId;
        }

        public function setLocation(?float $latitude, ?float $longitude)
        {
            if(($latitude === null) !== ($longitude === null)){
                throw new \InvalidArgumentException("Ongeldige breedtegraad. Geef zowel breedte- als lengtegraad op of laat beide leeg.");
            }

            if( $latitude !== null && ($latitude < -90 || $latitude > 90) || 
                $longitude !== null && ($longitude < -180 || $longitude > 180) ){
                throw new \InvalidArgumentException("Ongeldige gps-coördinaten.");
            }

            $this->latitude = $latitude;
            $this->longitude = $longitude;
        }

        public function setAddress(?string $address)
        {
            $address = trim($address) ?: null;
            $this->address = $address;
        }

        public function setDescription(?string $description)
        {
            $description = trim($description) ?: null;

            if($description !== null && mb_strlen($description) > 500){
                throw new \InvalidArgumentException("Ongeldige omschrijving. De omschrijving mag maximaal 500 tekens bevatten.");
            }

            $this->description = $description;
        }

        public function setClosingNote(?string $closingNote)
        {
            $closingNote = trim($closingNote) ?: null;

            if($closingNote !== null && mb_strlen($closingNote) > 500){
                throw new \InvalidArgumentException("Ongeldige afsluitnotitie. De afsluitnotitie mag maximaal 500 tekens bevatten.");
            }

            $this->closingNote = $closingNote;
        }

        // public function setCreatedAt(string $createdAt)
        // {
        //     $this->createdAt = $createdAt;
        // }

        //FUNCTIONS

        // klant:
        //   maakt oproep met create()
        //   kan oproep annuleren met cancel()  
        //   ziet oproepen met getByCustomer()
        public function create(int $customerId){
            //contoleer of de oproep al bestaat
            if($this->id !== null){
                throw new \Exception("Deze oproep bestaat al.");
            }

            //controleer of er een locatie is meegegeven gps-coördinaten of adres
            if($this->latitude === null && $this->address === null){
                throw new \Exception("Deel je gps-locatie of vul een adres in.");
            }

            //controleer of er een omschrijving is meegegeven als de categorie dat vereist
            if($this->categoryRequiresDescription() && $this->description === null){
                throw new \InvalidArgumentException("Voor deze categorie is een omschrijving verplicht.");
            }

            //controleer of het lidmaatschap actief is en bij deze klant hoort
            if(!self::membershipBelongsToActiveCustomer($this->membershipId, $customerId)){
                throw new \RuntimeException("Geen actief lidmaatschap gevonden voor dit voertuig.");
            }

            $conn = Db::getConnection();
            $conn->beginTransaction();

            try{
                $stmt = $conn->prepare('INSERT INTO calls (
                        fk_membership_id, 
                        fk_category_id, 
                        fk_urgency_id, 
                        fk_status_id,
                        latitude, 
                        longitude, 
                        address, 
                        description, 
                        created_at )
                    VALUES (
                        :membership_id, 
                        :category_id,
                        :urgency_id,
                        :status_id, 
                        :latitude,
                        :longitude,
                        :address,
                        :description,
                        :created_at)'
                );
                $stmt->execute([
                    ':membership_id' => $this->membershipId,
                    ':category_id' => $this->categoryId,
                    ':urgency_id' => $this->urgencyId,
                    ':status_id' => self::STATUS_OPEN,
                    ':latitude' => $this->latitude,
                    ':longitude' => $this->longitude,
                    ':address' => $this->address,
                    ':description' => $this->description,
                    ':created_at' => date('Y-m-d H:i:s')
                ]);

                $this->id = (int)$conn->lastInsertId();
                $this->statusId = self::STATUS_OPEN;
                CallStatusLog::create($this->id, self::STATUS_OPEN);

                $conn->commit();

            } catch (\Throwable $e) {
                $conn->rollBack();
                throw $e;
            }

            return $this->id;
        }

        public function cancel(){
            $this->updateStatus(self::STATUS_GEANNULEERD);
        }

        public static function getByCustomer(int $customerId):array {
            $conn = Db::getConnection();

            $stmt = $conn->prepare(self::overviewSelect() . '
                WHERE v.fk_customer_id = :customer_id
                ORDER BY c.created_at DESC');
            $stmt->bindValue(':customer_id', $customerId);
            $stmt->execute();

            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        }

        //pechverhelper:
        //  ziet oproepen met getOpenCalls() -> tonen met AJAX??
        //  ziet eigen oproeken met getByMechanic()
        //  past status aan met updateStatus()
        //  sluit oproep af met close()
        //  voegt notitie toe met addNote()
        public static function getOpenCalls():array{
            $conn = Db::getConnection();

            $stmt = $conn->prepare(self::overviewSelect() . ' 
                WHERE c.fk_status_id = :open
                ORDER BY c.fk_urgency_id DESC, c.created_at ASC');
            $stmt->bindValue(':open', self::STATUS_OPEN);
            $stmt->execute();

            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        }

        public static function getByMechanic(int $mechanicId):array{
            $conn = Db::getConnection();

            $stmt = $conn->prepare(self::overviewSelect() . ' 
                JOIN call_assignments ca ON c.id = ca.fk_call_id
                WHERE ca.fk_mechanic_id = :mechanic_id
                AND ca.is_no_show = FALSE
                ORDER BY c.created_at DESC');
            $stmt->bindValue(':mechanic_id', $mechanicId);
            $stmt->execute();

            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        }

        public function updateStatus(int $newStatusId){

            if($this->id === null){
                throw new \Exception("Bewaar de oproep eerst voordat je de status wijzigt.");
            }

            if(!$this->canChangeTo($newStatusId)){
                throw new \InvalidArgumentException("Deze statuswijziging is niet toegelaten.");
            }

            $conn = Db::getConnection();
            $conn->beginTransaction();
            try{
                $stmt = $conn->prepare('UPDATE calls SET fk_status_id = :status WHERE id = :id');
                $stmt->bindValue(':status', $newStatusId);
                $stmt->bindValue(':id', $this->id);
                $stmt->execute();

                CallStatusLog::create($this->id, $newStatusId);
                $this->statusId = $newStatusId;

                $conn->commit();
            } catch(\Throwable $e){
                $conn->rollBack();
                throw $e;
            }

        }

        public function close(string $closingNote){
            //eerst controleren, pas daarna opslaan
            if(!$this->canChangeTo(self::STATUS_AFGESLOTEN)){
                throw new \LogicException("Je kan een oproep pas afsluiten als je ter plaatse bent.");
            }

            $this->setClosingNote($closingNote);
            if($this->closingNote === null){
                throw new \InvalidArgumentException("Vul een afsluitnotitie in.");
            }

            $conn = Db::getConnection();
            $stmt = $conn->prepare('UPDATE calls SET closing_note = :closing_note WHERE id = :id');
            $stmt->bindValue(':closing_note', $this->closingNote);
            $stmt->bindValue(':id', $this->id);
            $stmt->execute();

            $this->updateStatus(self::STATUS_AFGESLOTEN);
        }


        //HULPFUNCTIONS
        public function canChangeTo(int $newStatusId){
            return in_array($newStatusId, self::STATUS_FLOW[$this->statusId] ?? []);
        }

        //statusgeschiedenis van oproep ophalen classe CallStatusLog
        public function getStatusHistory():array{
           return CallStatusLog::getCallHistory($this->id);
        }

        public function getCurrentAssignment(): ?CallAssignment {
            if($this->id === null){
                return null;
            }
            return CallAssignment::getCurrentForCall($this->id);
        }

        //SELECT query voor gemeenschappelijk overzicht
        private static function overviewSelect(){
            return 'SELECT 
                c.id, c.created_at, c.address, c.latitude, c.longitude, c.description,
                c.fk_status_id, s.name AS status,
                c.fk_urgency_id, u.name AS urgency,
                c.fk_category_id, cat.name AS category,
                v.plate_number
                FROM calls c
                JOIN statuses s ON c.fk_status_id = s.id
                JOIN urgencies u ON c.fk_urgency_id = u.id
                JOIN categories cat ON c.fk_category_id = cat.id
                JOIN memberships m ON c.fk_membership_id = m.id
                JOIN vehicles v ON m.fk_vehicle_id = v.id';
        }

        //bestaande oproep opvragen
        public static function getById(int $id){
            $conn = Db::getConnection();
            $stmt = $conn->prepare('SELECT * FROM calls WHERE id = :id');
            $stmt->execute([':id' => $id]);
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);

            return $row ? self::fromRow($row) : null;
        }

        //mogelijke statuswijzigingen ophalen (voor dropdown in UI)
        public function getAllowNextStatuses(): array { 
            return self::STATUS_FLOW[$this->statusId] ?? [];
        }
        
         //beschrijving verplicht voor deze categorie?
        private function categoryRequiresDescription(){
            $category = Category::getById($this->categoryId);
            if($category === null){
                throw new \InvalidArgumentException("Onbekende categorie.");
            }
            return $category->getRequiresDescription();
        }

        //mag deze klant een oproep maken?
        private static function membershipBelongsToActiveCustomer(int $membershipId, int $customerId): bool {
            $conn = Db::getConnection();
            $stmt = $conn->prepare(
                'SELECT COUNT(*)
                FROM memberships m
                JOIN vehicles v ON v.id = m.fk_vehicle_id
                WHERE m.id = :membership_id
                AND v.fk_customer_id = :customer_id
                AND m.start_date <= CURDATE()
                AND m.end_date >= CURDATE()
                AND m.cancellation_date IS NULL'
            );
            $stmt->bindValue(':membership_id', $membershipId);
            $stmt->bindValue(':customer_id', $customerId);
            $stmt->execute();

            return (int)$stmt->fetchColumn() > 0;
        }

        //databank rij omzetten naar object
        private static function fromRow(array $row): Call{
            $call = new Call();
            $call->id = (int)$row['id'];
            $call->membershipId = (int)$row['fk_membership_id'];
            $call->categoryId = (int)$row['fk_category_id'];
            $call->statusId = (int)$row['fk_status_id'];
            $call->urgencyId = (int)$row['fk_urgency_id'];
            $call->latitude = $row['latitude'] !== null ? (float)$row['latitude'] : null;
            $call->longitude = $row['longitude'] !== null ? (float)$row['longitude'] : null;
            $call->address = $row['address'];
            $call->description = $row['description'];
            $call->closingNote = $row['closing_note'];
            $call->createdAt = $row['created_at'];
            return $call;

        }
    }
