<?php
require_once "Page.php";
require_once "InternalEvent.php";

class InternalIEventPage extends Page
{
    private InternalEvent $model;
    
    public function passTitle(): string
    {
        return "Internal Events - All";
    }

    public function passTableName(): string
    {
        return 'internalevents';
    }

    protected function generateViewAll(): string
    {
        $db = self::openConnection();

        $sql = "SELECT * FROM $this->tableName WHERE IsActive = 1";

        $result = $db->query($sql);
        $html = '<div class="container">';
        $html .= '<div class="row gy-3">';

        foreach ($result as $row) 
            {
                $html .= '<div class="col-sm-12 col-md-6 col-lg-4 d-flex">';
                $html .= '<div class="card w-100 h-100">';
                $html .= '<div class="card-body">';
                $html .= '<p class="card-title h5">' . $row["Title"] . '</p>';
                $html .= '<p><strong>' . $row["ShortDescription"] . '</strong></p>';
                $html .= $row["ContentHTML"];
                $html .= '</div>';
                $html .= '<div class="card-footer">';
                $html .= '<button class="btn btn-primary">Edit</button>';
                $html .= '<form method="POST" style="display: inline-block;">';
                $html .= '<input type="hidden" name="Id" value="' . $row["Id"] . '">';
                $html .= '<button class="btn btn-danger" type="submit" name="' . self::ACTION . '" value="' . self::DELETE . '">Delete</button>';
                $html .= '</form>';
                $html .= '</div>';
                $html .= '</div>';
                $html .= '</div>';
        }
        $html .= '</div>';
        $html .= '</div>';
        return $html;
    }

    protected function generateViewAdd(): string
    {
        
    return '
    <div class="container">
        <form method="POST">
            <input type="hidden" name="' . self::ACTION . '" value="' . self::ADD_NEW . '">
            

            <div class="row gy-3">
                <div class="col-md-12 col-lg-6 col-xxl-4">
                    <div class="input-group">
                        <label class="input-group-text">
                            <i class="material-icons-round align-middle">label</i>
                            Title
                        </label>
                        <input name="Title" class="form-control validate" required>
                    </div>
                </div>

                <div class="col-md-12 col-lg-6 col-xxl-4">
                    <div class="input-group">
                        <label class="input-group-text">
                            <i class="material-icons-round align-middle">link</i>
                            Link
                        </label>
                        <input name="Link" class="form-control validate">
                    </div>
                </div>

                <div class="col-md-12 col-lg-6 col-xxl-4">
                    <div class="row">
                        <div class="col-auto">
                            <label class="form-check-label">
                                Public
                                <i class="material-icons-round align-middle">public</i>
                            </label>
                        </div>
                        <div class="form-switch form-check col-auto">
                            <input name="IsPublic" class="form-check-input validate" type="checkbox" value="1">
                            <label class="form-check-label">
                                <i class="material-icons-round align-middle">block</i>
                                Private
                            </label>
                        </div>
                    </div>
                </div>

                <div class="col-md-12 col-lg-6 col-xxl-4">
                    <div class="row">
                        <div class="col-auto">
                            <label class="form-check-label">
                                Cancelled
                                <i class="material-icons-round align-middle">cancel</i>
                            </label>
                        </div>
                        <div class="form-switch form-check col-auto">
                            <input name="IsCancelled" class="form-check-input validate" type="checkbox" value="1">
                            <label class="form-check-label">
                                <i class="material-icons-round align-middle">public</i>
                                Active
                            </label>
                        </div>
                    </div>
                </div>

                <div class="col-md-12 col-lg-6 col-xxl-4">
                    <div class="input-group">
                        <label class="input-group-text">
                            <i class="material-icons-round palette-accent-text-color align-middle">event</i>
                            Event date
                        </label>
                        <input name="EventDateTime" class="form-control validate" type="date">
                    </div>
                </div>

                <div class="col-md-12 col-lg-6 col-xxl-4">
                    <div class="input-group">
                        <label class="input-group-text">
                            <i class="material-icons-round palette-accent-text-color align-middle">today</i>
                            Publish date
                        </label>
                        <input name="PublishDateTime" class="form-control validate" type="date">
                    </div>
                </div>

                <div class="col-sm-12">
                    <label class="form-label">
                        <i class="material-icons-round palette-accent-text-color align-middle">description</i>
                        Short description
                    </label>
                    <textarea name="ShortDescription" class="form-control validate"></textarea>
                </div>

                <div class="col-sm-12">
                    <label class="form-label">
                        <i class="material-icons-round palette-accent-text-color align-middle">newspaper</i>
                        Content
                    </label>
                    <textarea name="ContentHTML" class="form-control validate" required></textarea>
                </div>

                <div class="col-sm-12">
                    <label class="form-label">
                        <i class="material-icons-round palette-accent-text-color align-middle">feed</i>
                        Meta description
                    </label>
                    <textarea name="MetaDescription" class="form-control validate"></textarea>
                </div>

                <div class="col-sm-12">
                    <label class="form-label">
                        <i class="material-icons-round palette-accent-text-color align-middle">subtitles</i>
                        Meta tags
                    </label>
                    <textarea name="MetaTags" class="form-control validate"></textarea>
                </div>

                <div class="col-sm-12">
                    <label class="form-label">
                        <i class="material-icons-round palette-accent-text-color align-middle">notes</i>
                        Notes
                    </label>
                    <textarea name="Notes" class="form-control validate"></textarea>
                </div>

                <div class="col-sm-12">
                    <button type="submit" class="btn btn-primary">Create</button>
                </div>
            </div>
        </form>
    </div>';

        }
    
    

    protected function generateViewEdit(): string
    {
        return "";
    }

    protected function enterModelDataFromForm(): void
{
    $this->model = new InternalEvent();

    $this->model->Title = $_POST["Title"] ?? null;
    $this->model->Link = $_POST["Link"] ?? null;
    $this->model->IsPublic = isset($_POST["IsPublic"]) ? 1 : 0;
    $this->model->IsCancelled = isset($_POST["IsCancelled"]) ? 1 : 0;
    $this->model->EventDateTime = $_POST["EventDateTime"] ?? null;
    $this->model->PublishDateTime = $_POST["PublishDateTime"] ?? null;
    $this->model->ShortDescription = $_POST["ShortDescription"] ?? null;
    $this->model->ContentHTML = $_POST["ContentHTML"] ?? null;
    $this->model->MetaDescription = $_POST["MetaDescription"] ?? null;
    $this->model->MetaTags = $_POST["MetaTags"] ?? null;
    $this->model->Notes = $_POST["Notes"] ?? null;
    $this->model->IsActive = 1;
}

    protected function addNew(): void
{
    $this->enterModelDataFromForm();

    $db = self::openConnection();

    $sql = "INSERT INTO {$this->tableName}
    (
        Title,
        Link,
        IsPublic,
        IsCancelled,
        EventDateTime,
        PublishDateTime,
        ShortDescription,
        ContentHTML,
        MetaDescription,
        MetaTags,
        Notes,
        IsActive
    )
    VALUES
    (
        :Title,
        :Link,
        :IsPublic,
        :IsCancelled,
        :EventDateTime,
        :PublishDateTime,
        :ShortDescription,
        :ContentHTML,
        :MetaDescription,
        :MetaTags,
        :Notes,
        :IsActive
    )";

    $stmt = $db->prepare($sql);

    $stmt->bindParam(":Title", $this->model->Title);
    $stmt->bindParam(":Link", $this->model->Link);
    $stmt->bindParam(":IsPublic", $this->model->IsPublic, PDO::PARAM_INT);
    $stmt->bindParam(":IsCancelled", $this->model->IsCancelled, PDO::PARAM_INT);
    $stmt->bindParam(":EventDateTime", $this->model->EventDateTime);
    $stmt->bindParam(":PublishDateTime", $this->model->PublishDateTime);
    $stmt->bindParam(":ShortDescription", $this->model->ShortDescription);
    $stmt->bindParam(":ContentHTML", $this->model->ContentHTML);
    $stmt->bindParam(":MetaDescription", $this->model->MetaDescription);
    $stmt->bindParam(":MetaTags", $this->model->MetaTags);
    $stmt->bindParam(":Notes", $this->model->Notes);
    $stmt->bindParam(":IsActive", $this->model->IsActive, PDO::PARAM_INT);

    $stmt->execute();

}

    protected function edit(): void
    {
        return;
    }
}
