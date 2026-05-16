<?php
namespace SimplePHPMailer;

class Exception extends \Exception {}

class PHPMailer {
    public $Host = 'localhost';
    public $Port = 25;
    public $SMTPSecure = '';
    public $SMTPAuth = false;
    public $Username = '';
    public $Password = '';
    public $From = '';
    public $FromName = '';
    public $Subject = '';
    public $Body = '';
    public $AltBody = '';
    public $ErrorInfo = '';
    public $SMTPDebug = 0; // 0 = off, 1 = client messages, 2 = client and server messages

    private $to = [];
    private $socket;
    private $is_html = false;

    public function isSMTP() {
        // Always SMTP in this simple version
        return true;
    }

    public function isHTML($bool) {
        $this->is_html = $bool;
    }

    public function setFrom($address, $name = '') {
        $this->From = $address;
        $this->FromName = $name;
    }

    public function addAddress($address, $name = '') {
        $this->to[] = [$address, $name];
    }

    public function send() {
        $this->ErrorInfo = '';
        try {
            $this->connect();
            $this->auth();
            $this->sendMail();
            $this->quit();
            return true;
        } catch (Exception $e) {
            $this->ErrorInfo = $e->getMessage();
            if ($this->socket) {
                fclose($this->socket);
            }
            throw $e;
        }
    }

    private function connect() {
        $protocol = '';
        if ($this->SMTPSecure == 'ssl') {
            $protocol = 'ssl://';
        }
        
        $remote = $protocol . $this->Host . ':' . $this->Port;
        if ($this->SMTPDebug > 0) error_log("Connecting to $remote");

        $this->socket = @stream_socket_client($remote, $errno, $errstr, 30);
        
        if (!$this->socket) {
            throw new Exception("Connection failed: $errno $errstr");
        }
        
        $this->readResponse();
        $this->sendCommand('EHLO ' . gethostname());
        
        if ($this->SMTPSecure == 'tls') {
            $this->sendCommand('STARTTLS');
            if (!stream_socket_enable_crypto($this->socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                 throw new Exception("TLS negotiation failed");
            }
            $this->sendCommand('EHLO ' . gethostname());
        }
    }

    private function auth() {
        if ($this->SMTPAuth) {
            $this->sendCommand('AUTH LOGIN');
            $this->sendCommand(base64_encode($this->Username));
            $this->sendCommand(base64_encode($this->Password));
        }
    }

    private function sendMail() {
        $this->sendCommand("MAIL FROM: <{$this->From}>");
        
        foreach ($this->to as $recipient) {
            $this->sendCommand("RCPT TO: <{$recipient[0]}>");
        }
        
        $this->sendCommand('DATA');
        
        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Date: " . date('r') . "\r\n";
        $headers .= "From: {$this->FromName} <{$this->From}>\r\n";
        
        foreach ($this->to as $recipient) {
            $headers .= "To: " . ($recipient[1] ? "{$recipient[1]} <{$recipient[0]}>" : $recipient[0]) . "\r\n";
        }
        
        $headers .= "Subject: {$this->Subject}\r\n";
        $headers .= "Message-ID: <" . md5(uniqid(time())) . "@{$this->Host}>\r\n";
        $headers .= "X-Mailer: SimplePHPMailer\r\n";
        
        if ($this->is_html) {
            $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        } else {
            $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
        }
        
        fwrite($this->socket, $headers . "\r\n" . $this->Body . "\r\n.\r\n");
        $this->readResponse();
    }
    
    private function quit() {
        $this->sendCommand('QUIT');
        fclose($this->socket);
    }
    
    private function sendCommand($cmd) {
        if ($this->SMTPDebug > 1) error_log("CLIENT: $cmd");
        fwrite($this->socket, $cmd . "\r\n");
        $this->readResponse();
    }
    
    private function readResponse() {
        $response = '';
        while (($line = fgets($this->socket, 515)) !== false) {
            $response .= $line;
            if (substr($line, 3, 1) == ' ') break;
        }
        if ($this->SMTPDebug > 1) error_log("SERVER: $response");
        
        // Basic error checking
        $code = substr($response, 0, 3);
        if ($code >= 400) {
            throw new Exception("SMTP Error: $response");
        }
        
        return $response;
    }
}
