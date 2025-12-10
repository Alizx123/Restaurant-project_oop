<?php

namespace Aslam\Test\Model;

use Aslam\Test\public\Model;


class Category extends Model
{
    protected $tableName = 'category_List';

    public function getAllCategories()
    {
        $query = "SELECT * FROM   $this->tableName Where status = 1 and delete_flag = 0 order by name ASC";
        $this->query($query);
        return $this->resultSet();
    }
}