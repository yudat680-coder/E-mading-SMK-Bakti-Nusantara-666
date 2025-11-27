<?php 
// Validasi artikel ID sebelum output apapun
$article_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($article_id <= 0) { 
    header('Location: index.php'); 
    exit; 
}

// Mulai output buffering
ob_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    $page_title = 'Detail Artikel - E-Mading Digital';
    include 'partials/header.php';
} catch (Exception $e) {
    die('Error loading header: ' . $e->getMessage());
}

$stmt = $pdo->prepare("SELECT a.*, u.nama as penulis, u.avatar as penulis_avatar, k.nama_kategori FROM artikel a JOIN users u ON a.id_user = u.id_user JOIN kategori k ON a.id_kategori = k.id_kategori WHERE a.id_artikel = ? AND (a.status = 'publish' OR a.status = 'published')");
$stmt->execute([$article_id]);
$article = $stmt->fetch();

if (!$article) { 
    ob_end_clean();
    header('Location: index.php'); 
    exit; 
}

// Increment views
$update_views = $pdo->prepare("UPDATE artikel SET views = views + 1 WHERE id_artikel = ?");
$update_views->execute([$article_id]);

$likes_stmt = $pdo->prepare("SELECT COUNT(*) as total FROM likes WHERE id_artikel = ?");
$likes_stmt->execute([$article_id]);
$total_likes = $likes_stmt->fetch()['total'];

$user_liked = false;
if (isset($_SESSION['user_id'])) {
    $user_like_stmt = $pdo->prepare("SELECT id_like FROM likes WHERE id_artikel = ? AND id_user = ?");
    $user_like_stmt->execute([$article_id, $_SESSION['user_id']]);
    $user_liked = $user_like_stmt->fetch() ? true : false;
}

// Check column structure first
try {
    $check_columns = $pdo->query("SHOW COLUMNS FROM komentar");
    $columns = $check_columns->fetchAll(PDO::FETCH_COLUMN);
    $comment_column = in_array('komentar', $columns) ? 'komentar' : 'isi_komentar';
    $date_column = in_array('created_at', $columns) ? 'created_at' : 'tanggal';
} catch (Exception $e) {
    $comment_column = 'isi_komentar';
    $date_column = 'tanggal';
}

$comments_stmt = $pdo->prepare("SELECT k.*, u.nama as user_name, u.avatar FROM komentar k JOIN users u ON k.id_user = u.id_user WHERE k.id_artikel = ? ORDER BY k.$date_column DESC");
$comments_stmt->execute([$article_id]);
$comments = $comments_stmt->fetchAll();
?>

<link rel="stylesheet" href="css/comment-actions.css">
<style>
.like-btn {
    background: #fff;
    border: 2px solid #ff6b6b;
    color: #ff6b6b;
    padding: 10px 20px;
    border-radius: 25px;
    cursor: pointer;
    font-size: 16px;
    transition: all 0.3s;
}
.like-btn:hover {
    background: #ff6b6b;
    color: #fff;
}
.like-btn.liked {
    background: #ff6b6b;
    color: #fff;
}
.comment-form {
    margin: 30px 0;
}
.comment-form textarea {
    width: 100%;
    padding: 15px;
    border: 1px solid #ddd;
    border-radius: 8px;
    min-height: 100px;
    font-size: 14px;
    resize: vertical;
}
.comment-form button {
    background: #007bff;
    color: #fff;
    border: none;
    padding: 10px 30px;
    border-radius: 5px;
    cursor: pointer;
    margin-top: 10px;
}
.comment-form button:hover {
    background: #0056b3;
}
.comment-item {
    border-bottom: 1px solid #f0f0f0;
    padding-bottom: 20px;
    margin-bottom: 20px;
}
.comment-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #007bff;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    margin-right: 15px;
}
</style>

<div class="container p-t-40 p-b-80">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <h1 class="f1-l-3 cl2 p-b-16"><?php echo htmlspecialchars($article['judul']); ?></h1>
            
            <div class="flex-wr-s-s p-b-20" style="align-items: center;">
                <?php if (!empty($article['penulis_avatar']) && file_exists('uploads/'.$article['penulis_avatar'])): ?>
                    <img src="uploads/<?php echo htmlspecialchars($article['penulis_avatar']); ?>" alt="<?php echo htmlspecialchars($article['penulis']); ?>" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; margin-right: 10px;">
                <?php else: ?>
                    <div style="width: 40px; height: 40px; border-radius: 50%; background: #007bff; color: white; display: flex; align-items: center; justify-content: center; font-weight: bold; margin-right: 10px;">
                        <?php echo strtoupper(substr($article['penulis'], 0, 1)); ?>
                    </div>
                <?php endif; ?>
                <span class="f1-s-3 cl8 p-r-20"><?php echo htmlspecialchars($article['penulis']); ?></span>
                <span class="f1-s-3 cl8 p-r-20"><i class="zmdi zmdi-calendar m-r-3"></i><?php echo date('d F Y', strtotime($article['tanggal'])); ?></span>
                <span class="f1-s-3 cl8"><i class="zmdi zmdi-tag m-r-3"></i><?php echo htmlspecialchars($article['nama_kategori']); ?></span>
            </div>

            <?php 
            $image_path = '';
            if (!empty($article['gambar'])) {
                if (file_exists($article['gambar'])) {
                    $image_path = $article['gambar'];
                } elseif (file_exists('uploads/'.$article['gambar'])) {
                    $image_path = 'uploads/'.$article['gambar'];
                }
            }
            if ($image_path): 
            ?>
            <div class="p-b-30"><img src="<?php echo htmlspecialchars($image_path); ?>" alt="<?php echo htmlspecialchars($article['judul']); ?>" style="width:100%;border-radius:8px;"></div>
            <?php endif; ?>

            <div class="f1-s-11 cl6 p-b-25" style="line-height:1.8;"><?php echo nl2br(htmlspecialchars(isset($article['konten']) ? $article['konten'] : $article['isi'])); ?></div>

            <?php if (isset($_SESSION['user_id'])): ?>
            <button id="likeBtn" class="like-btn <?php echo $user_liked ? 'liked' : ''; ?>" data-article-id="<?php echo $article_id; ?>">
                ❤️ <span id="likeCount"><?php echo $total_likes; ?></span> Suka
            </button>
            <?php else: ?>
            <button class="like-btn" onclick="alert('Silakan login untuk menyukai artikel'); window.location.href='login.php';">
                ❤️ <span><?php echo $total_likes; ?></span> Suka
            </button>
            <?php endif; ?>
            
            <hr style="margin:30px 0;">
            
            <h4 class="f1-l-4 cl2 p-b-20">Komentar (<?php echo count($comments); ?>)</h4>
            
            <?php if (isset($_SESSION['user_id'])): ?>
            <div class="comment-form">
                <form id="commentForm">
                    <input type="hidden" name="article_id" value="<?php echo $article_id; ?>">
                    <textarea name="comment" id="commentText" placeholder="Tulis komentar..." required></textarea>
                    <button type="submit">Kirim Komentar</button>
                </form>
            </div>
            <?php else: ?>
            <p class="f1-s-11 cl8 p-b-20">Silakan <a href="login.php">login</a> untuk memberikan komentar.</p>
            <?php endif; ?>
            
            <div id="commentsList">
                <?php if (count($comments) > 0): ?>
                    <?php foreach ($comments as $c): ?>
                    <div class="comment-item" data-comment-id="<?php echo $c['id_komentar']; ?>">
                        <div style="display:flex;">
                            <?php if (!empty($c['avatar']) && file_exists('uploads/'.$c['avatar'])): ?>
                                <img src="uploads/<?php echo htmlspecialchars($c['avatar']); ?>" class="comment-avatar" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; margin-right: 15px;" alt="<?php echo htmlspecialchars($c['user_name']); ?>">
                            <?php else: ?>
                                <div class="comment-avatar"><?php echo strtoupper(substr($c['user_name'], 0, 1)); ?></div>
                            <?php endif; ?>
                            <div style="flex:1;">
                                <h6 class="f1-s-12 cl2" style="margin:0 0 5px 0;font-weight:600;"><?php echo htmlspecialchars($c['user_name']); ?></h6>
                                <span class="f1-s-3 cl8"><?php echo date('d F Y, H:i', strtotime($c[$date_column])); ?></span>
                                <p class="comment-text f1-s-11 cl6 p-t-10" style="margin:0;line-height:1.6;"><?php echo nl2br(htmlspecialchars($c[$comment_column])); ?></p>
                                
                                <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $c['id_user']): ?>
                                <div class="comment-actions">
                                    <button class="edit-comment-btn" data-comment-id="<?php echo $c['id_komentar']; ?>">Edit</button>
                                    <button class="delete-comment-btn" data-comment-id="<?php echo $c['id_komentar']; ?>">Hapus</button>
                                </div>
                                
                                <div class="edit-form" id="edit-form-<?php echo $c['id_komentar']; ?>">
                                    <textarea class="edit-textarea"><?php echo htmlspecialchars($c[$comment_column]); ?></textarea>
                                    <div>
                                        <button class="save-edit-btn" data-comment-id="<?php echo $c['id_komentar']; ?>">Simpan</button>
                                        <button class="cancel-edit-btn cancel-btn" data-comment-id="<?php echo $c['id_komentar']; ?>">Batal</button>
                                    </div>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="f1-s-11 cl8">Belum ada komentar.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php 
include 'partials/footer.php'; 
ob_end_flush();
?>

<!-- Pastikan jQuery tersedia -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('#likeBtn').click(function() {
        var btn = $(this);
        console.log('Like button clicked, article_id:', btn.data('article-id'));
        
        $.post('ajax/like.php', {
            article_id: btn.data('article-id')
        }, function(response) {
            console.log('Like response:', response);
            if (response.success) {
                $('#likeCount').text(response.total_likes || response.total);
                btn.toggleClass('liked', response.liked);
            } else {
                alert(response.message || 'Terjadi kesalahan');
            }
        }, 'json').fail(function(xhr, status, error) {
            console.error('Like request failed:', xhr.responseText);
            alert('Gagal menghubungi server: ' + error);
        });
    });
    
    $('#commentForm').submit(function(e) {
        e.preventDefault();
        console.log('Comment form submitted');
        
        $.post('ajax/comment.php', $(this).serialize(), function(response) {
            console.log('Comment response:', response);
            if (response.success) {
                var editActions = '';
                <?php if (isset($_SESSION['user_id'])): ?>
                editActions = '<div class="comment-actions"><button class="edit-comment-btn" data-comment-id="' + response.comment.id + '">Edit</button><button class="delete-comment-btn" data-comment-id="' + response.comment.id + '">Hapus</button></div><div class="edit-form" id="edit-form-' + response.comment.id + '"><textarea class="edit-textarea">' + response.comment.content + '</textarea><div><button class="save-edit-btn" data-comment-id="' + response.comment.id + '">Simpan</button><button class="cancel-edit-btn cancel-btn" data-comment-id="' + response.comment.id + '">Batal</button></div></div>';
                <?php endif; ?>
                var avatarHtml = '';
                if (response.comment.avatar) {
                    avatarHtml = '<img src="uploads/' + response.comment.avatar + '" class="comment-avatar" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; margin-right: 15px;" alt="' + response.comment.user_name + '">';
                } else {
                    avatarHtml = '<div class="comment-avatar">' + response.comment.user_name.charAt(0).toUpperCase() + '</div>';
                }
                var newComment = '<div class="comment-item" data-comment-id="' + response.comment.id + '"><div style="display:flex;">' + avatarHtml + '<div style="flex:1;"><h6 class="f1-s-12 cl2" style="margin:0 0 5px 0;font-weight:600;">' + response.comment.user_name + '</h6><span class="f1-s-3 cl8">' + response.comment.date + '</span><p class="comment-text f1-s-11 cl6 p-t-10" style="margin:0;line-height:1.6;">' + response.comment.content.replace(/\n/g, '<br>') + '</p>' + editActions + '</div></div></div>';
                if ($('#commentsList p:contains("Belum ada komentar")').length > 0) {
                    $('#commentsList').html(newComment);
                } else {
                    $('#commentsList').prepend(newComment);
                }
                $('#commentText').val('');
                var currentCount = parseInt($('h4').text().match(/\d+/)[0]);
                $('h4').text('Komentar (' + (currentCount + 1) + ')');
            } else {
                alert(response.message || 'Gagal mengirim komentar');
            }
        }, 'json').fail(function(xhr, status, error) {
            console.error('Comment failed:', xhr.responseText);
            alert('Gagal menghubungi server');
        });
    });
    
    // Edit comment
    $(document).on('click', '.edit-comment-btn', function() {
        var commentId = $(this).data('comment-id');
        var commentItem = $(this).closest('.comment-item');
        var editForm = $('#edit-form-' + commentId);
        
        commentItem.find('.comment-text, .comment-actions').hide();
        editForm.show();
    });
    
    // Cancel edit
    $(document).on('click', '.cancel-edit-btn', function() {
        var commentId = $(this).data('comment-id');
        var commentItem = $(this).closest('.comment-item');
        var editForm = $('#edit-form-' + commentId);
        
        editForm.hide();
        commentItem.find('.comment-text, .comment-actions').show();
    });
    
    // Save edit
    $(document).on('click', '.save-edit-btn', function() {
        var commentId = $(this).data('comment-id');
        var newComment = $('#edit-form-' + commentId + ' .edit-textarea').val();
        
        console.log('Editing comment ID:', commentId, 'New text:', newComment);
        
        if (!newComment.trim()) {
            alert('Komentar tidak boleh kosong');
            return;
        }
        
        $.post('ajax/edit_comment.php', {
            comment_id: commentId,
            comment: newComment
        }, function(response) {
            console.log('Edit response:', response);
            if (response.success) {
                var commentItem = $('[data-comment-id="' + commentId + '"]');
                commentItem.find('.comment-text').html(response.comment.replace(/\n/g, '<br>'));
                commentItem.find('.edit-form').hide();
                commentItem.find('.comment-text, .comment-actions').show();
            } else {
                alert(response.message || 'Gagal mengedit komentar');
                console.error('Edit failed:', response);
            }
        }, 'json').fail(function(xhr, status, error) {
            console.error('Edit request failed:', xhr.responseText);
            alert('Gagal menghubungi server');
        });
    });
    
    // Delete comment
    $(document).on('click', '.delete-comment-btn', function() {
        if (!confirm('Apakah Anda yakin ingin menghapus komentar ini?')) {
            return;
        }
        
        var commentId = $(this).data('comment-id');
        
        $.post('ajax/delete_comment.php', {
            comment_id: commentId
        }, function(response) {
            if (response.success) {
                $('[data-comment-id="' + commentId + '"]').fadeOut(300, function() {
                    $(this).remove();
                    var currentCount = parseInt($('h4').text().match(/\d+/)[0]);
                    $('h4').text('Komentar (' + Math.max(0, currentCount - 1) + ')');
                    
                    if ($('.comment-item').length === 0) {
                        $('#commentsList').html('<p class="f1-s-11 cl8">Belum ada komentar.</p>');
                    }
                });
            } else {
                alert(response.message || 'Gagal menghapus komentar');
            }
        }, 'json');
    });
});
</script>
