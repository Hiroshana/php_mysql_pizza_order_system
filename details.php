<?php 
    include "config/db_connect.php";

   if(isset($_POST['delete'])){
       $id_to_delete = mysqli_real_escape_string($conn, $_POST['id_to_delete']);
       $sql = "DELETE FROM pizzas WHERE id = $id_to_delete";   

       if(mysqli_query($conn, $sql)){
           // success
           header('Location: index.php');
       } else {
           // failure
           echo 'query error: ' . mysqli_error($conn);
       }
    }


    // check GET request id parameter
    if(isset($_GET['id'])){     
        $id = mysqli_real_escape_string($conn, $_GET['id']);  

        $sql = "SELECT * FROM pizzas WHERE id = $id";

        // make query and get result
        $result = mysqli_query($conn, $sql);

        // fetch the resulting row as an array
        $pizza = mysqli_fetch_assoc($result);

        mysqli_free_result($result);
        mysqli_close($conn);    
    }
?>

<!DOCTYPE html>
<html lang="en">
    <?php include "template_parts/header.php" ?>
    <div class="container center grey-text">
        <?php if($pizza): ?>
            <h4><?php echo htmlspecialchars($pizza['title']); ?></h4>
            <p>Created by: <?php echo htmlspecialchars($pizza['email']); ?></p>
            <p>Ingredients: <?php echo htmlspecialchars($pizza['ingredients']); ?></p>
            <p>Created at: <?php echo htmlspecialchars($pizza['created_at']); ?></p>

            <!-- DELETE FORM -->
             <form action="details.php" method="POST">
                <input type="hidden" name="id_to_delete" value="<?php echo $pizza['id'] ?>">
                <input type="submit" name="delete" value="Delete" class="btn brand z-depth-0">  
             </form>
        <?php else: ?>
            <h5>No such pizza exists!</h5>
        <?php endif; ?>
        <a href="index.php" class="btn brand z-depth-0">Back to Home</a>    
    </div>
    <?php include "template_parts/footer.php"?>
</html>