<?php 
    session_start();
    if(isset($_SESSION['id']) && $_SESSION['email'] == 'saihtetaung991@gmail.com'){
        
    
    include "../db_connect.php";
    
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
    //var_dump($_POST);
    $category_data =$_POST['category'];
    $category_id=$_POST['category_id'];
    //echo $category_data."and".$category_id;

    $sql="UPDATE categories SET name=:category_data WHERE id=:id";
    $stmt=$conn->Prepare($sql);
    $stmt->bindParam(":category_data",$category_data);
    $stmt->bindParam(":id",$category_id);
    $stmt->execute();

   
    header("Location:categories.php");
    }else{
        include "layouts/navSidebar.php";
        
        $category_id=$_GET['id'];
        $sql="SELECT * FROM categories WHERE id=:category_id";
        $stmt=$conn->Prepare($sql);
        $stmt->bindParam(":category_id",$category_id);
        $stmt->execute();
        $category=$stmt->fetch(PDO::FETCH_ASSOC);
    }
?>
<main>
        <div class="container-fluid px-4">
           
            <div class="mt-3">
                 <h1 class="mt-4 d-inline">Category</h1>
                 <a href="create_post.php" class="btn btn-lg btn-danger float-end">Cancle</a>
            </div>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="posts.php">Category<a></li>
                <li class="breadcrumb-item active"> / Category</li>
            </ol>
            
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i>
                    Create Posts
                </div>
                <div class="card-body">
                    <form action="<?php htmlspecialchars($_SERVER["PHP_SELF"])?>" method="post">
                        <input type="hidden" name="category_id" value="<?=$category["id"]?>">
                        <div class="mb-3">
                            <label for="category" class="form-label">Category Name</label>
                            <input type="type" class="form-control" id="category" name="category" value="<?=$category['name'] ?>">
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button class="btn btn-primary" type="submit">Create</button>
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