<?php
    namespace App;

    class Review {
        private ?int $id = null;
        private int $callId;
        private int $score;
        private ?string $comment = null;
        private ?string $createdAt = null;

        //GETTERS & SETTERS
        public function getId(): ?int{
            return $this->id;
        }

        public function getCallId(): int{
            return $this->callId;
        }

        public function getScore(): int{
            return $this->score;
        }

        public function getComment(): ?string{
            return $this->comment;
        }

        public function getCreatedAt(): ?string{
            return $this->createdAt;
        }

        public function setCallId(int $callId){
            if($callId < 1){
                throw new \InvalidArgumentException("Deze oproep bestaat niet.");
            }
            $this->callId = $callId;
        }

        public function setScore(int $score){
            if($score < 1 || $score > 5){
                throw new \InvalidArgumentException("De score moet tussen 1 en 5 liggen.");
            }
            $this->score = $score;
        }

        public function setComment(?string $comment){
            $comment = trim($comment ?? '') ?: null;

            if($comment !== null && mb_strlen($comment) > 500){
                throw new \InvalidArgumentException("De opmerking mag maximaal 500 tekens bevatten.");
            }
            $this->comment = $comment;
        }

        //FUNCTIONS

        public function create(int $customerId){
            if($this->id !== null){
                throw new \LogicException("Review bestaat al.");
            }

            //bestaat de oproep wel?
            $call = Call::getById($this->callId);
            if($call === null){
                throw new \InvalidArgumentException("Deze oproep bestaat niet.");
            }

            if($call->getStatusId() !== Call::STATUS_AFGESLOTEN){
                throw new \LogicException("Je kan pas een review toevoegen als de oproep is afgesloten.");
            }

            if(!self::callBelongsToCustomer($this->callId, $customerId)){
                throw new \LogicException("Je kan alleen een review toevoegen aan je eigen oproepen.");
            }

            if(self::getByCall($this->callId) !== null){
                throw new \LogicException("Je hebt deze oproep al beoordeeld.");
            }

            $conn = Db::getConnection();
            $stmt = $conn->prepare(
                "INSERT INTO reviews (fk_call_id, score, comment, created_at) 
                VALUES (:call_id, :score, :comment, :created_at)");
            $stmt->bindValue(':call_id', $this->callId);
            $stmt->bindValue(':score', $this->score);
            $stmt->bindValue(':comment', $this->comment);
            $stmt->bindValue(':created_at', date('Y-m-d H:i:s'));
            $stmt->execute();

            $this->id = (int)$conn->lastInsertId();
            return $this->id;

        }

        public static function getByCall(int $callId): ?Review{
            $conn = Db::getConnection();
            $stmt = $conn->prepare("SELECT * FROM reviews WHERE fk_call_id = :call_id");
            $stmt->bindValue(':call_id', $callId);
            $stmt->execute();
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);

            return $row ? self::fromRow($row) : null;
        }

        private static function callBelongsToCustomer(int $callId, int $customerId): bool{
            $conn = Db::getConnection();
            $stmt = $conn->prepare(
                "SELECT COUNT(*) FROM calls c
                JOIN memberships m ON c.fk_memberschip_id = m.id
                JOIN vehicles v ON m.fk_vehicle_id = v.id
                WHERE c.id = :call_id 
                AND v.fk_customer_id = :customer_id");
            $stmt->bindValue(':call_id', $callId);
            $stmt->bindValue(':customer_id', $customerId);
            $stmt->execute();

            return (int)$stmt->fetchColumn() > 0;
        }

        private static function fromRow(array $row): Review{
            $review = new Review();
            $review->id = (int)$row['id'];
            $review->callId = (int)$row['fk_call_id'];
            $review->score = (int)$row['score'];
            $review->comment = $row['comment'];
            $review->createdAt = $row['created_at'];

            return $review;
        }

    }