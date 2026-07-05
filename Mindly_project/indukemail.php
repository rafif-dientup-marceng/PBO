<?php

class Email {

    protected $to;
    protected $subject;
    protected $message;

    public function setTo($to){
        $this->to = $to;
    }

    public function setSubject($subject){
        $this->subject = $subject;
    }

    public function setMessage($message){
        $this->message = $message;
    }

}
?>