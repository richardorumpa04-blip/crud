<?php
namespace Src\Controllers;


class VersionController extends BaseController
{
    public function show()
    {
        $version = "1.1.0"; 

        return $this->ok(['version' => $version]);
    }
}