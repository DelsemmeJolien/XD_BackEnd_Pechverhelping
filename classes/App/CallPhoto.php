<?php
    namespace App;

    class CallPhoto {

        //map voor foto's op de server
        private const UPLOAD_DIR = __DIR__ . '/../../uploads/calls/';

        //pad dat in de database wordt opgeslagen
        private const PUBLIC_PATH = '/uploads/calls/';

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

    }