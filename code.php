
  if(isset($_POST['update']))
    {
        $title = $_POST['title'];
        $id = $_POST["id"];
    
        // Old video name from hidden input
        $old_video = $_POST['hidden_video'];
    
        if(!empty($_FILES['video']['tmp_name'])) {
    
            // New video upload
            $video = time().'_'.$_FILES['video']['name'];
            move_uploaded_file($_FILES['video']['tmp_name'], 'videos/'.$video);
    
            // Delete old video if exists
            if(!empty($old_video) && file_exists('videos/'.$old_video)) {
                unlink('videos/'.$old_video);
            }
    
        } else {
            // No new upload, keep old video
            $video = $old_video;
        }
    
        $sql = "UPDATE `video` SET video='$video', title='$title' WHERE `id`='$id'";
    
        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Video Updated Successfully');window.location='add-video.php'</script>";
        } else {
            echo "<script>alert('Failed');window.location='add-video.php'</script>";
        }
    }
   
    if(!empty($_GET['id']))
    {
        $id = $_GET['id'];
    
        // Step 1: Get video filename
        $result = $conn->query("SELECT video FROM video WHERE id = '$id'");
        
        if($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $video = $row['video'];
    
            // Step 2: Delete file from folder
            if(!empty($video) && file_exists('videos/'.$video)) {
                unlink('videos/'.$video);
            }
        }
    
        // Step 3: Delete DB record
        $sql = "DELETE FROM video WHERE id='$id'";
    
        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Video deleted Successfully');window.location='add-video.php'</script>";
        } else {
            echo "Error deleting record: " . $conn->error;
        }
    }
