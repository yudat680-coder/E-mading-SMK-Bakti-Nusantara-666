waktu<?php
session_start();
require_once 'config/database.php';

echo "<h3>Test AJAX Endpoints</h3>";

// Test session
echo "<h4>Session Info:</h4>";
echo "User ID: " . ($_SESSION['user_id'] ?? 'Not set') . "<br>";
echo "User Role: " . ($_SESSION['user_role'] ?? 'Not set') . "<br>";
echo "Logged In: " . ($_SESSION['logged_in'] ?? 'Not set') . "<br>";

// Test like endpoint
echo "<h4>Test Like Endpoint:</h4>";
if (isset($_SESSION['user_id'])) {
    echo "<button onclick=\"testLike()\">Test Like</button>";
    echo "<div id=\"likeResult\"></div>";
} else {
    echo "Please login first";
}

// Test comment endpoint
echo "<h4>Test Comment Endpoint:</h4>";
if (isset($_SESSION['user_id'])) {
    echo "<form onsubmit=\"testComment(event)\">
            <input type=\"text\" id=\"testComment\" placeholder=\"Test comment\" required>
            <button type=\"submit\">Test Comment</button>
          </form>";
    echo "<div id=\"commentResult\"></div>";
} else {
    echo "Please login first";
}

?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function testLike() {
    $.post('ajax/like.php', {
        article_id: 1
    }, function(response) {
        $('#likeResult').html('<pre>' + JSON.stringify(response, null, 2) + '</pre>');
    }, 'json').fail(function(xhr) {
        $('#likeResult').html('<pre style="color:red;">' + xhr.responseText + '</pre>');
    });
}

function testComment(e) {
    e.preventDefault();
    $.post('ajax/comment.php', {
        article_id: 1,
        comment: $('#testComment').val()
    }, function(response) {
        $('#commentResult').html('<pre>' + JSON.stringify(response, null, 2) + '</pre>');
    }, 'json').fail(function(xhr) {
        $('#commentResult').html('<pre style="color:red;">' + xhr.responseText + '</pre>');
    });
}
</script>