<?php
    namespace App;

    abstract class User {
        protected int $id;
        protected string $firstname;
        protected string $lastname;
        protected string $email;
        protected string $passwordHash;
        protected string $phone;
        protected bool $isActive;

        
        public static function login(string $email, string $password){
            
        }

        public function logout() {
            
        }

        public static function findByEmail(string $email) {

        }


        // password hashing and verification
        public function setPassword(string $password) {
            $this->passwordHash = password_hash($password, PASSWORD_BCRYPT);
        }

        public function verifyPassword(string $password) {
            return password_verify($password, $this->passwordHash);
        }




        // Getters
        public function getId() {
            return $this->id;
        }

        public function getFirstname() {
            return $this->firstname;
        }

        public function getLastname() {
            return $this->lastname;
        }

        public function getEmail() {
            return $this->email;
        }

        public function getPhone() {
            return $this->phone;
        }

        public function getIsActive() {
            return $this->isActive;
        }

        public function getPasswordHash() {
            return $this->passwordHash;
        }

        // Setters
        public function setId(int $id) {
            $this->id = $id;
        }

        public function setFirstname(string $firstname) {
            if (empty(trim($firstname))) {
                throw new \Exception("Firstname cannot be empty.");
            }
            $this->firstname = trim($firstname);
        }

        public function setLastname(string $lastname) {
            if (empty(trim($lastname))) {
                throw new \Exception("Lastname cannot be empty.");
            }
            $this->lastname = trim($lastname); 
        }

        public function setEmail(string $email) {
            if (empty(trim($email))) {
                throw new \Exception("Email cannot be empty.");
            }
            $this->email = $email;
        }

        public function setPhone(string $phone) {
            $this->phone = $phone;
        }

        public function setIsActive(bool $isActive) {
            $this->isActive = $isActive;
        }




        // Volledige naam teruggeven
        public function getFullName() {
            return $this->firstname . " " . $this->lastname;
        }

    } 