<?php

class InternalEvent
{
    public int $Id = 0;
    public ?string $Title = null;
    public ?string $Link = null;
    public int $IsPublic = 0;
    public int $IsCancelled = 0;
    public ?string $EventDateTime = null;
    public ?string $PublishDateTime = null;
    public ?string $ShortDescription = null;
    public ?string $ContentHTML = null;
    public ?string $MetaDescription = null;
    public ?string $MetaTags = null;
    public ?string $Notes = null;
    public int $IsActive = 1;
}