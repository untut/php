<?php
class User
{
    public $login;
    public $password;
    public $email;
    public $id;
    public $created;

    public function __construct($login = '', $password = '', $email = '', $id = 0, $created = '')
    {
        $this->login = $login;
        $this->password = $password;
        $this->email = $email;
        $this->id = $id;
        $this->created = $created;
    }
}
