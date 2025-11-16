 <!-- Create a tag management system for blog posts:

Store tags as an array
Convert tags to string for display
Convert tag string back to array
Check if specific tag exists
Sort tags alphabetically
Given:

$tags = ["PHP", "Web Development", "Programming", "MySQL", "Backend"];

Expected Output:

Tags as array: ["PHP", "Web Development", "Programming", "MySQL", "Backend"]

Tags as string: PHP, Web Development, Programming, MySQL, Backend

"PHP" tag exists

"JavaScript" tag not found

Sorted tags: Backend, MySQL, PHP, Programming, Web Development

Total tags: 5 -->

<?php
$tags = ["PHP", "Web Development", "Programming", "MySQL", "Backend"];

echo "Tags as array: ";
print_r($tags);

$tagString = implode(", ", $tags);
echo "<br>Tags as string: $tagString<br>";

echo (in_array("PHP", $tags)) ? "\"PHP\" tag exists<br>" : "\"PHP\" tag not found<br>";
echo (in_array("JavaScript", $tags)) ? "\"JavaScript\" tag exists<br>" : "\"JavaScript\" tag not found<br>";

sort($tags);
echo "Sorted tags: " . implode(", ", $tags) . "<br>";
echo "Total tags: " . count($tags);
?>
