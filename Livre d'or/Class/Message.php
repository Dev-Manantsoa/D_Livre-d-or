<?php 
class Message{

    const Limite_name = 3 ;
    const Limite_message = 10 ;
    private $username; //creer une proprieter
    private $message;
    private $date;

    public function  __construct(string $username , string $message , ?DateTime $date=null ) //qui prends la veleur de Datetime sinon null
    {
        $this->username = $username;
        $this->message = $message;
        $this->date = $date ?: new DateTime(); //creer une nouvelle datetime
    }
    
    public function IsValid(): bool
    {
        // return strlen($this->username) >= self::Limite_name &&  strlen($this->message) >= self::Limite_message;
        return empty($this->getError());
    }

    public function getError() :array{
        $errors = [];
        if(strlen($this->username) < self::Limite_name ){ //self veut dire utiliser le variable dans le class declarer seulement
            $errors ['username'] = 'Votre pseudo est trop court' ;
        }
        if(strlen($this->message) < self::Limite_message ){  // strlen conter les lettres dans un variable string
            $errors ['message'] = 'Votre message est trop court' ;
        }
        return $errors;
    }

    public function toJSON() :string
    {
        return json_encode([
            'username' => $this->username,
            'message' => $this->message,
            'date' => $this->date->getTimestamp()
        ]);
    }  

    public function toHtml() : string{
        $username = htmlentities($this->username);
        $date = $this->date->format(' d/m/Y à H:i'); 
        $message = nl2br(htmlentities($this->message));
        return <<<Html
    <p>
        <strong>{$username}</strong> le<em>{$date}</em><br>
        {$message}
    </p>
Html;
    }
}
