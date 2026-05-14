<?php

abstract class Page
{
    public string $title;
    public string $tableName;

    public const ACTION = "ACTION";
    public const ADD_NEW = "ADD_NEW";
    public const EDIT = "EDIT";
    public const CREATE_VIEW = "CREATE_VIEW";
    public const EDIT_VIEW = "EDIT_VIEW";
    public const DELETE = "DELETE";

    public function __construct()
    {
        $this->title = $this->passTitle();
        $this->tableName = $this->passTableName();
    }

    abstract public function passTitle(): string;
    abstract public function passTableName(): string;

    protected abstract function generateViewAll(): string;
    protected abstract function generateViewAdd(): string;
    protected abstract function generateViewEdit(): string;
    protected function generateHeader(): string
    {
        return '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>internal events- ' . htmlspecialchars($this->title) . '</title>
        <link rel="stylesheet" href="css/bootstrap.min.css" />
        <link href="https://fonts.googleapis.com/css?family=Material+Icons|Material+Icons+Outlined|Material+Icons+Two+Tone|Material+Icons+Round|Material+Icons+Sharp" rel="stylesheet">
    </head>
    <body>
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <h1>' . htmlspecialchars($this->title) . '</h1>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12">
                    <form method="POST">
                        <button type="submit" name="' . self::ACTION . '" value="' . self::CREATE_VIEW . '" class="btn btn-primary">Create new</button>
                        <button class="btn btn-primary" type="submit">All</button>
                    </form>
                </div>
            </div>
        </div>
        <hr>
    ';
    }

    protected  function generateFooter(): string
    {
        return '
        <script src="js/bootstrap.min.js"></script>
    </body>
    </html>
    ';
    }
    protected abstract function edit(): void;
    protected abstract function addNew(): void;
    protected abstract function enterModelDataFromForm(): void;
    protected function delete(): void
    {
        $id = $_POST["Id"] ?? null;
        $db = self::openConnection();
        $sql = "UPDATE  {$this->tableName} SET IsActive = 0 WHERE Id = :id";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }

    protected static function openConnection(): PDO
    {
        return new PDO(
            "mysql:host=localhost;dbname=phpadvanced",
            "root"
        );
    }

    public function initialize(): void
    {
        if (($_POST[self::ACTION] ?? null) == self::ADD_NEW) {
        $this->addNew();
        header("Location: index.php");
        exit;
    }
        echo $this->generateHeader();
        
        
            switch ($_POST[self::ACTION] ?? null) {
        case self::CREATE_VIEW:
            echo $this->generateViewAdd();
            break;

        case self::DELETE:
            $this->delete();
            header("Location: index.php");
            exit;

        case self::EDIT:
            $this->edit();
            echo $this->generateViewAll();
            break;

        case self::EDIT_VIEW:
            echo $this->generateViewEdit();
            break;

        default:
            echo $this->generateViewAll();
            break;
        }
        echo $this->generateFooter();
    }
}
