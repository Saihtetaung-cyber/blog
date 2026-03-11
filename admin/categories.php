<?php
    session_start();
     include "../db_connect.php";
    if(isset($_SESSION['id']) && $_SESSION['email']=='saihtetaung991@gmail.com'){
      

        if($_SERVER['REQUEST_METHOD']=='POST'){
            $category_id=$_POST['category_id'];

            $sql="DELETE FROM categories WHERE id=:category_id";
            $stmt=$conn->Prepare($sql);
            $stmt->bindParam(":category_id",$category_id);
            $stmt->execute();

            header('location:categories.php');
        }else{
    include "layouts/navSidebar.php";
    $sql = "SELECT * FROM categories ORDER BY id DESC";
    $smt=$conn->Prepare($sql);
    $smt->execute();
    $categoreis = $smt->fetchAll();
    //var_dump($categoreis);
        }
?>

 <main>
        <div class="container-fluid px-4">
           
            <div class="mt-3">
                 <h1 class="mt-4 d-inline">Categories</h1>
                 <a href="create_categry.php" class="btn btn-lg btn-primary float-end">Create Category</a>
            </div>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                <li class="breadcrumb-item active">Categories</li>
            </ol>
            
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i>
                    Categories
                </div>
                <div class="card-body">
                    <table id="datatablesSimple">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Action</th>
                                
                            </tr>
                        </thead>
                        <tbody>
                           <?php
                                foreach($categoreis as $category){
                           ?>
                            <tr>
                                <td><?=$category["name"]?></td>
                                 <td>
                                    <a href="" class="btn btn-outline-primary">Detail</a>
                                    <a href="edit_categry.php?id=<?=$category['id']?>" class="btn btn-outline-warning">Edit</a>
                                    <a  class="btn btn-outline-danger delete" data-id="<?=$category['id'] ?>">Delete</a>
                                </td>
                            </tr>
                            <?php
                                }
                            ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>Name</th>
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
                        <input type="hidden" id="post_id" name="category_id">
                        <button type="submit" class="btn btn-danger">Yes</button>
                    </form>
                </div>
                </div>
            </div>
        </div>
<?php
    include "layouts/footer.php";
        }else{
              header('location:../index.php');
    
        }
?>      