<?php 
    session_start();
    if(isset($_SESSION['id']) && $_SESSION['email'] == 'saihtetaung991@gmail.com'){
        
    include "../db_connect.php";
    
    if($_SERVER["REQUEST_METHOD"]=="POST"){
        $user_name =$_POST['user_name'];
        $user_email =$_POST['user_email'];
        $user_password =$_POST['user_password'];
        $user_id=$_POST['id'];
        $old_image=$_POST['old_image'];

        $user_img =$_FILES['user_image'];
    //var_dump($user_img);

        if(isset($user_img) && $user_img['size']>0){
            $folder_name ='user_image/';
            $image_path=$folder_name.$user_img['name'];
            // echo $image_path;
            $tamp_name=$user_img['tmp_name'];
            move_uploaded_file($tamp_name,$image_path);
        }else{
            $image_path=$old_image;
        }
        $sql ="UPDATE users SET name=:name, email=:email, password=:password,profile=:img WHERE id=:id";
        $stmt = $conn->Prepare($sql);
        $stmt->bindParam(":name",$user_name);
        $stmt->bindParam(":email",$user_email);
        $stmt->bindParam(":password",$user_password);
        $stmt->bindParam(":img",$image_path);
        $stmt->bindParam(':id',$user_id);
        $stmt->execute();
            
        
        header("Location:users.php");
    }else{
        include "layouts/navSidebar.php";
        $user_id=$_GET['id'];
        $sql="SELECT * FROM users WHERE id=:user_id";
        $stmt=$conn->Prepare($sql);
        $stmt->bindParam(':user_id',$user_id);
        $stmt->execute();
        $user=$stmt->fetch(PDO::FETCH_ASSOC);
    }
?>
<main>
        <div class="container-fluid px-4">
           
            <div class="mt-3">
                 <h1 class="mt-4 d-inline">User</h1>
                 <a href="create_post.php" class="btn btn-lg btn-danger float-end">Cancle</a>
            </div>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="posts.php">User<a></li>
                <li class="breadcrumb-item active"> / User</li>
            </ol>
            
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i>
                    Create Users
                </div>
                <div class="card-body">
                    <form action="<?php htmlspecialchars($_SERVER["PHP_SELF"]) ?>" method="Post" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?=$user['id']?>">
                        <div class="mb-3">
                            <label for="user_name" class="form-label">Name</label>
                            <input type="type" name="user_name" class="form-control" id="user_name" value="<?=$user['name']?>">
                        </div>
                        <div class="mb-3">
                            <label for="user_email" class="form-label">email</label>
                            <input type="email" name="user_email" class="form-control" id="user_email" value="<?=$user['email']?>">
                        </div>
                        <div class="mb-3">
                            <label for="user_password" class="form-label">Password</label>
                            <input type="password" name="user_password" class="form-control" id="user_password" value="<?=$user["password"]?>">
                        </div>
                       
                        <div class="mb-3">
                            <label for="profile" class="form-label">Profile</label>
                            
                            <ul class="nav nav-tabs" id="myTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home-tab-pane" type="button" role="tab" aria-controls="home-tab-pane" aria-selected="true">Image</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile-tab-pane" type="button" role="tab" aria-controls="profile-tab-pane" aria-selected="false">New Image</button>
                                </li>
                                
                            </ul>
                            <div class="tab-content" id="myTabContent">
                                <div class="tab-pane fade show active" id="home-tab-pane" role="tabpanel" aria-labelledby="home-tab" tabindex="0">
                                    <input type="hidden" name="old_image" value="<?=$user['profile']?>">
                                     <img src="<?=$user['profile']?>" alt="" width="300px" height="300px" class="py-3">
                                </div>
                                <div class="tab-pane fade" id="profile-tab-pane" role="tabpanel" aria-labelledby="profile-tab" tabindex="0">
                                    <input type="file" class="form-control my-3" id="profile" name="user_image">
                                </div>
                                    
                            </div>
                        </div>
                    
                        <div class="d-grid gap-2">
                            <button class="btn btn-primary" type="submit">Add</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
</main>

<?php
    include "layouts/footer.php";
}else{
    header('location:../index.php');
}
?>