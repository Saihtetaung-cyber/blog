<?php 
   session_start();
   if(!isset($_SESSION['id'])){
        header('location:../index.php');
   }else{
    include "../db_connect.php";
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
    //var_dump($_POST);
    $id=$_POST["postID"];
    $title = $_POST["title"];
    $category = $_POST["category"];
    $user_id = $_SESSION['id'];
    $description = $_POST['description'];
    $old_image = $_POST['old_image'];

    //echo "$title and $category and $description and $old_image";
    $image_array  = $_FILES['image'];
    //var_dump($image_array);
    //File Upload
    if(isset($image_array) && $image_array['size']>0){
        $folder_name = 'images/';
        $image_path = $folder_name.$image_array['name'];
        //echo $image_path;

        $tamp_name = $image_array['tmp_name'];
        move_uploaded_file($tamp_name,$image_path);
    }else{
        $image_path = $old_image;
    }

    $sql = "UPDATE posts SET title=:title, image=:image_path, description=:description, category_id=:category_id, user_id=:user_id WHERE id=:id";
    $stmt=$conn->Prepare($sql);
    $stmt->bindParam(":title",$title);
    $stmt->bindParam(":id",$id);
    $stmt->bindParam(":image_path",$image_path);
    $stmt->bindParam(":description",$description);
    $stmt->bindParam(":category_id",$category);
    $stmt->bindParam(":user_id",$user_id);
    $stmt->execute();
    
    header("Location:posts.php");
    }else{
    
        $id=$_GET['id']; 
        $sql = "SELECT * FROM posts WHERE id=:post_id";
        $stmt=$conn->Prepare($sql);
        $stmt->bindParam(":post_id",$id);
        $stmt->execute();
        $post=$stmt->fetch(PDO::FETCH_ASSOC);
        //var_dump($post);
    // include "layouts/navSidebar.php";
    
        $sql="SELECT * FROM categories";
        $stmt=$conn->prepare($sql);
        $stmt->execute();
        $categories = $stmt->fetchAll();
        //var_dump($categories);
    }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Dashboard - SB Admin</title>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
         <link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.js"></script>

        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>

        
    </head>
    <body class="sb-nav-fixed">
        <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
            <!-- Navbar Brand-->
            <a class="navbar-brand ps-3" href="index.html">Start Bootstrap</a>
            <!-- Sidebar Toggle-->
            <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
            <!-- Navbar Search-->
            <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
                <div class="input-group">
                    <input class="form-control" type="text" placeholder="Search for..." aria-label="Search for..." aria-describedby="btnNavbarSearch" />
                    <button class="btn btn-primary" id="btnNavbarSearch" type="button"><i class="fas fa-search"></i></button>
                </div>
            </form>
            <!-- Navbar-->
            <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="#!">Settings</a></li>
                        <li><a class="dropdown-item" href="#!">Activity Log</a></li>
                        <li><hr class="dropdown-divider" /></li>
                        <li><a class="dropdown-item" href="#!">Logout</a></li>
                    </ul>
                </li>
            </ul>
        </nav>
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            <div class="sb-sidenav-menu-heading">Core</div>
                            <a class="nav-link" href="index.html">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Dashboard
                            </a>
                            
                            <div class="sb-sidenav-menu-heading">Addons</div>
                            <a class="nav-link" href="posts.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-chart-area"></i></div>
                                Posts
                            </a>
                             <a class="nav-link" href="categories.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-chart-area"></i></div>
                                Categories
                            </a>
                             <a class="nav-link" href="users.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-chart-area"></i></div>
                                Users
                            </a>
                            <a class="nav-link" href="tables.html">
                                <div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>
                                Tables
                            </a>
                        </div>
                    </div>
                    <div class="sb-sidenav-footer">
                        <div class="small">Logged in as:</div>
                        Start Bootstrap
                    </div>
                </nav>
            </div>
            <div id="layoutSidenav_content">
<main>
        <div class="container-fluid px-4">
           
            <div class="mt-3">
                 <h1 class="mt-4 d-inline">Posts</h1>
                 <a href="create_post.php" class="btn btn-lg btn-danger float-end">Cancle</a>
            </div>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="posts.php">Posts<a></li>
                <li class="breadcrumb-item active"> / Posts</li>
            </ol>
            
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i>
                    Create Posts
                </div>
                <div class="card-body">
                    <form action="<?php htmlspecialchars($_SERVER["PHP_SELF"]) ?>" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="postID" value="<?=$post["id"]?>">
                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input type="type" class="form-control" id="title" name="title" value="<?=$post['title']?>">
                        </div>
                        <div class="mb-3">
                            <label for="category" class="form-label">Categories</label>
                            <select class="form-select" id="category" name="category" aria-label="Default select example">
                                <option selected>Choose...</option>

                                <?php
                                    foreach($categories as $category){
                                ?>
                                    <option  value="<?= $category["id"]?>" <?=$post['category_id']==$category['id'] ? 'selected':'' ?> ><?=$category["name"]?></option>
                                <?php
                                    }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="image" class="form-label">Image</label>
                            
                            <ul class="nav nav-tabs" id="myTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="image-tab" data-bs-toggle="tab" data-bs-target="#image-tab-pane" type="button" role="tab" aria-controls="image-tab-pane" aria-selected="true">Image</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="new-image-tab" data-bs-toggle="tab" data-bs-target="#new-image-tab-pane" type="button" role="tab" aria-controls="new-image-tab-pane" aria-selected="false">New Image</button>
                                </li>
                                
                            </ul>
                            <div class="tab-content" id="myTabContent">
                                <div class="tab-pane fade show active" id="image-tab-pane" role="tabpanel" aria-labelledby="image-tab" tabindex="0">
                                    <input type="hidden" name="old_image" value="<?=$post['image']?>">
                                    <img src="<?=$post['image']?>" alt="" width="300px" height="300px" class="py-3">
                                </div>
                                <div class="tab-pane fade" id="new-image-tab-pane" role="tabpanel" aria-labelledby="new-image-tab" tabindex="0">
                                    <input type="file" class="form-control my-3" id="image" name="image">
                                </div>
                                
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea  id="summernote" name="description"><?= $post["description"] ?></textarea>
                        </div>
                        <div class="d-grid gap-2">
                            <button class="btn btn-primary" type="submit">Create</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
</main>
<footer class="py-4 bg-light mt-auto">
                    <div class="container-fluid px-4">
                        <div class="d-flex align-items-center justify-content-between small">
                            <div class="text-muted">Copyright &copy; Your Website 2023</div>
                            
                            <div>
                                <a href="#">Privacy Policy</a>
                                &middot;
                                <a href="#">Terms &amp; Conditions</a>
                                
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
        
        

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
        <script src="assets/demo/chart-area-demo.js"></script>
        <script src="assets/demo/chart-bar-demo.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="js/datatables-simple-demo.js"></script>

        <script>
      $('#summernote').summernote({
        placeholder: 'Hello stand alone ui',
        tabsize: 2,
        height: 120,
        toolbar: [
          ['style', ['style']],
          ['font', ['bold', 'underline', 'clear']],
          ['color', ['color']],
          ['para', ['ul', 'ol', 'paragraph']],
          ['table', ['table']],
          ['insert', ['link', 'picture', 'video']],
          ['view', ['fullscreen', 'codeview', 'help']]
        ]
      });
    </script>
        
      
    </body>
</html>

 
<?php
   }
    //include "layouts/footer.php";
?>