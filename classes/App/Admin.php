<?php
    namespace App;

    class Admin extends User {

        // pechverhelper toevoegen
        public function addMechanic(Mechanic $mechanic) {
            $conn = Db::getConnection();

            $conn->beginTransaction();

            try {
                // gebruiker toevoegen
                $stmt = $conn->prepare('INSERT INTO users (fk_role_id, first_name, last_name, email, password_hash, phone, is_active) 
                    VALUES (:role_id, :firstname, :lastname, :email, :password_hash, :phone, :is_active)');

                $stmt->bindValue(':role_id', 3);
                $stmt->bindValue(':firstname', $mechanic->getFirstname());
                $stmt->bindValue(':lastname', $mechanic->getLastname());
                $stmt->bindValue(':email', $mechanic->getEmail());
                $stmt->bindValue(':password_hash', $mechanic->getPasswordHash());
                $stmt->bindValue(':phone', $mechanic->getPhone());
                $stmt->bindValue(':is_active', 1);

                $stmt->execute();

                // ID van de nieuwe gebruiker ophalen
                $userId = (int) $conn->lastInsertId();

                // pechverhelper toevoegen
                $stmt = $conn->prepare('INSERT INTO mechanics (fk_user_id, enterprise_number, fk_address_id) 
                    VALUES (:user_id, :enterprise_number, :address_id)');

                $stmt->bindValue(':user_id', $userId);
                $stmt->bindValue(':enterprise_number', $mechanic->getEnterpriseNumber());
                $stmt->bindValue(':address_id', $mechanic->getAddressId());

                $stmt->execute();

                $conn->commit();

            } catch (\Throwable $e) {
                if ($conn->inTransaction()) {
                    $conn->rollBack();
                }

                throw $e;
            }

            $mechanic->setId($userId);
            $mechanic->setIsActive(true);
        }

        // gebruiker deactiveren
        public function deactivateUser(User $user) {
            $conn = Db::getConnection();

            $stmt = $conn->prepare('UPDATE users SET is_active = 0 WHERE id = :id');

            $stmt->bindValue(':id', $user->getId());
            $stmt->execute();

            $user->setIsActive(false);
        }
    }