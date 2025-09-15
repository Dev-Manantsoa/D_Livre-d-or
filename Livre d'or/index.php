
<?php
require_once 'Class/Message.php';
require_once 'Class/GuestBook.php';
$errors = null;
$success= false;
$guestbook = new GuestBook( __DIR__ . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'messages');
if(isset($_POST['username'], $_POST['message'])){
    $message = new Message($_POST['username'],$_POST['message']);
    if($message->IsValid()){
        $guestbook->addMessage($message); 
        $success =true;
        $_POST =[];
    }else{
        $errors = $message->getError();
}
}

$messages = $guestbook->getMessages();
$title= "Livre d'or";
require 'elements/header.php';?>


<div class="container-fluid">
    <div class="row">
        <div class="col-md-6">
        <?php if(!empty($errors)): ?>
            <div class="alert alert-danger mt-4">
                Formulaire Invalide
            </div>
        <?php else: ?>
            <div class="alert alert-success mt-4">
                Formulaire Envoyer
            </div>
        <?php endif ?>
            <h4 class="text-center"><strong>Livre d'or</strong></h4>
            <form action="" method="POST" class="form-group">
                <input type="text" value="<?= htmlentities($_POST['username'] ?? '') ?> " class="form-control <?= isset($errors['username']) ? 'is-invalid' : 'is-valid' ; ?>" name="username"  placeholder="Pseudo">
                <?php if(isset($errors['username'])): ?>
                    <div class="invalid-feedback text-center"><?= $errors['username'] ?></div>
                <?php endif ?>
                <textarea type="text" class="form-control mt-2 <?= isset($errors['message']) ? 'is-invalid' : 'is-valid' ; ?>" name="message" placeholder="Message"><?= htmlentities($_POST['message'] ?? '' ) ?></textarea>
                <?php if(isset($errors['message'])): ?>
                    <div class="invalid-feedback text-center"><?= $errors['message'] ?></div>
                <?php endif ?>
                <input type="submit" class="btn btn-primary mt-2 w-100" value="Envoyer" placeholder="Message">
            </form>
        </div>
        <div class="col-md-6"  style="border: solid 1px black; margin-top : 25px; height: 95vh" >
             <?php if(!empty($messages)): ?>
                <h4 class="mt-2 fw-bold text-center " style="color: Black;">Messages</h4>
                <?php foreach($messages as $message): ?>
                    <?= $message->toHtml() ;?>
                <?php endforeach ?>
            <?php endif ?>
        </div>
    </div>
</div>

<?php
$title= "Livre d'or";
require 'elements/footer.php';?>