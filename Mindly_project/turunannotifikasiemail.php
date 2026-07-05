<?php

require_once 'Email.php';

class NotifikasiEmail extends Email {

    public function kirimEmail()
    {
        $header = "From: admin@mindly.com";

        return mail(
            $this->to,
            $this->subject,
            $this->message,
            $header
        );
    }

}
?>