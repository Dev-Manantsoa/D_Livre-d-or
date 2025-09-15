<?php
require_once 'Message.php' ;
class GuestBook{

    private $file ;
    public function __construct(string $file)
    {
        $directory=dirname($file);
        if(!is_dir($directory)){ //savoir si il exite une dossier
            mkdir($directory ,0777 , true); // creer une dossier ,permision et true
        }
        if(!file_exists($file)){ // Savoir si le fichier existe
            touch($file); // creer le fichier
        }
        $this->file = $file;
    }

    public function addMessage(Message $message): void
    {
        file_put_contents($this->file , $message->toJSON() . PHP_EOL , FILE_APPEND); // Mettre une texte dans le fichier

    }

    public function getMessages() : array
    {
        $content  = trim(file_get_contents($this->file)); // effacer les espacements
        $lines = explode(PHP_EOL, $content); // exploser les sauts de ligne PHP_EOL
        $message = [];
        foreach($lines as $line){
            $data = json_decode($line , true);
            $message[] = new Message($data['username'] , $data['message'] , new DateTime ("@". $data['date']));
        }
         return array_reverse($message); //renverser le tableau
    }
}