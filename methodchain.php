<?php
class Test{
    function demo(){
        echo 'Hello';
        return $this;
    }
    function hii(){
        echo 'hii';
        return $this;
    }
    function good(){
        echo 'good';
        return $this;
    }
    function bye(){
        echo 'bye';
        return $this;
    }
}
$obj = new Test;
$obj->demo()->hii()->bye()->good();