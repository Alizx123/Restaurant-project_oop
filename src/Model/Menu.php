<?php

namespace Aslam\Test\Model;

use Aslam\Test\public\Model;


class Menu extends Model
{
    protected $tableName = 'menu_List';

    public function getAllMenuies()
    {
        $query = "SELECT * FROM   $this->tableName Where status = 1 and delete_flag = 0 order by name ASC";
        $this->query($query);
        return $this->resultSet();
    }
}