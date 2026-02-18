<?php
include('db_connect.php'); // make sure this connects to your DB

// Initialize variables
$id = $name = $price = $stock = $img = "";
$edit = false;

if(isset($_GET['id'])) {
    // Editing an existing bread
    $edit = true;
    $id = intval($_GET['id']);
    $res = $conn->query("SELECT * FROM breads WHERE id=$id");
    $bread = $res->fetch_assoc();
    $name = $bread['name'];
    $price = $bread['price'];
    $stock = $bread['stock'];
    $img = $bread['img'];
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    
    // Handle image upload
    if(isset($_FILES['img']) && $_FILES['img']['name'] != "") {
        $img = time() . '_' . $_FILES['img']['name'];
        move_uploaded_file($_FILES['img']['tmp_name'], '../image/' . $img);
    }

    if($edit) {
        $conn->query("UPDATE breads SET name='$name', price=$price, stock=$stock, img='$img' WHERE id=$id");
        header("Location: admin_dashboard.php");
    } else {
        $conn->query("INSERT INTO breads (name, price, stock, img, is_archived) VALUES ('$name', $price, $stock, '$img', 0)");
        header("Location: admin_dashboard.php");
    }
}
?>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="name" placeholder="Bread Name" value="<?php echo htmlspecialchars($name); ?>" required>
    <input type="number" name="price" placeholder="Price" value="<?php echo htmlspecialchars($price); ?>" required>
    <input type="number" name="stock" placeholder="Stock" value="<?php echo htmlspecialchars($stock); ?>" required>
    <input type="file" name="img" <?php if(!$edit) echo 'required'; ?>>
    <?php if($edit && $img): ?>
        <img src="../image/<?php echo $img; ?>" width="50">
    <?php endif; ?>
    <button type="submit"><?php echo $edit ? 'Update' : 'Add'; ?> Bread</button>
</form>
