<?php
    session_start();
    if(!isset($_SESSION['id'])){
        header('location:../index.php');
    }else{
    include "../db_connect.php";
    
    
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $id = $_POST['post_id'];
        //echo $id;

        $sql = "DELETE FROM posts WHERE id= :post_id ";
        $stmt =$conn->Prepare($sql);
        $stmt->bindParam(":post_id",$id);
        $stmt->execute();
        header("location:posts.php");
        
    }else{

    include "layouts/navSidebar.php";
    $sql = "SELECT posts.*,users.name as user_name,categories.name as categories_name FROM posts INNER JOIN categories ON posts.category_id=categories.id INNER JOIN users ON posts.user_id=users.id ORDER BY id DESC";
    $smt=$conn->Prepare($sql);
    $smt->execute();
    $data = $smt->FetchAll();
    //var_dump($data);
    }
?>
    <main>
        <div class="container-fluid px-4">
           
            <div class="mt-3">
                 <h1 class="mt-4 d-inline">Tables</h1>
                 <a href="createposts.php" class="btn btn-lg btn-primary float-end">Create Post</a>
            </div>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                <li class="breadcrumb-item active">Tables</li>
            </ol>
            
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i>
                    Posts
                </div>
                <div class="card-body">
                    <table id="datatablesSimple">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>User</th>
                                <th>Category</th>
                                <th>Action</th>
                                
                            </tr>
                        </thead>
                        <tbody id="tbody">
                            <?php 
                                
                                foreach($data as $d){ 
                                    if($_SESSION['id']==$d['user_id']){
                            ?>
                            <tr>
                                <td><?=$d["title"]?></td>
                                <td><?=$d["user_name"] ?></td>
                                <td><?= $d["categories_name"]?></td>
                                <td>
                                    <a href="" class="btn btn-outline-primary">Detail</a>
                                    <a href="edit_post.php?id=<?=$d['id']?>" class="btn btn-outline-warning">Edit</a>
                                    <a  class="btn btn-outline-danger delete" data-id="<?=$d['id']?>">Delete</a>
                                </td>
                            </tr>
                            <?php
                                    }
                                }
                            ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                 <th>Title</th>
                                <th>User</th>
                                <th>Category</th>
                                <th>Action</th>
                            </tr>
                        </tfoot>
                        
                    </table>
                </div>
            </div>
        </div>
    </main>
    <!-- Modal -->
        <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h1 class="text-danger">Are you sure delete<h1>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">NO</button>
                    <form action="" method="post">
                        <input type="hidden" id="post_id" name="post_id">
                        <button type="submit" class="btn btn-danger">Yes</button>
                    </form>
                </div>
                </div>
            </div>
        </div>
<?php
    include "layouts/footer.php";
                            }
?>      
