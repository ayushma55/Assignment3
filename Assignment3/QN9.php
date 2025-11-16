 <!-- Create a program that censors inappropriate words from a comment:

Replace bad words with asterisks (****)
Count how many words were censored
Display both original and censored text
    Given:    

    $comment = "This is a damn good product but the service is hell";

    $badWords = ["damn", "hell"];

    Expected Output:

    Original: This is a damn good product but the service is hell

    Censored: This is a **** good product but the service is ****

    Words censored: 2 -->


    <?php
$comment = "This is a damn good product but the service is hell";
$badWords = ["damn", "hell"];

echo "Original: $comment<br>";

$censored = $comment;
$count = 0;

foreach($badWords as $bad){
    if(str_contains($censored, $bad)){
        $censored = str_replace($bad, "****", $censored);
        $count++;
    }
}

echo "Censored: $censored<br>";
echo "Words censored: $count";
?>
