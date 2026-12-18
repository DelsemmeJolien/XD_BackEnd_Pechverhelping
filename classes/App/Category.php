<?php
    namespace App;

    class Category {
        private int $id;
        private string $name;
        private bool $descriptionRequired = false;

        //GETTERS & SETTERS
        public function getId()
        {
            return $this->id;
        }

        public function getName()
        {
            return $this->name;
        }

        public function getRequiresDescription():bool
        {
            return $this->descriptionRequired;
        }

        public function setName(string $name)
        {
            $name = trim($name);

            if (empty($name)) {
                throw new \InvalidArgumentException('Vul een naam in voor de categorie.');
            }
            if(mb_strlen($name) > 255){
                throw new \InvalidArgumentException('De naam van de categorie mag maximaal 255 tekens bevatten.');
            }

            $this->name = $name;
            return $this;
        }

        public function setRequiresDescription(bool $descriptionRequired)
        {
            $this->descriptionRequired = $descriptionRequired;

            return $this;
        }

        //FUNCTIONS
        //alle categorieën ophalen uit de database alfabetisch gesorteerd voor dropdown in UI
        public static function getAllCategories(){
            $conn = Db::getConnection();
            $stmt = $conn->prepare('SELECT * FROM categories ORDER BY name ASC');
            $stmt->execute();

            //return $stmt->fetchAll(\PDO::FETCH_ASSOC);

            $categories = [];
            while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
                $categories[] = self::fromRow($row); 
            }
            return $categories;
        }

        //categorie ophalen op basis van id
        public static function getById(int $id){
            $conn = Db::getConnection();
            $stmt = $conn->prepare('SELECT * FROM categories WHERE id = :id');
            $stmt->bindValue(':id', $id);
            $stmt->execute();
            $result = $stmt->fetch(\PDO::FETCH_ASSOC);

            return $result ? self::fromRow($result) : null;
        }

        //categorie object maken op basis van database row
        public static function fromRow(array $row): Category {
            $category = new Category();
            $category->id = $row['id'];
            $category->name = $row['name'];
            $category->setRequiresDescription((bool)$row['description_required']);
            return $category;
        }

    }