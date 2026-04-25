<?php
$conn = mysqli_connect("localhost", "root", "", "sdc310_wk3pa");

$id = -1;
$name = "";
$dob = "";
$color = "";
$place = "";
$nickname = "";

$add = false;
$edit = false;
$update = false;
$delete = false;

if (isset($_POST['id'])) {
    $id = $_POST['id'];
    $add = isset($_POST['add']);
    $edit = isset($_POST['edit']);
    $update = isset($_POST['update']);
    $delete = isset($_POST['delete']);
}

if ($add) {
    $name = $_POST['name'];
    $dob = $_POST['dob'];
    $color = $_POST['color'];
    $place = $_POST['place'];
    $nickname = $_POST['nickname'];

    $query = "INSERT INTO personalinfo (Name, DOB, FavoriteColor, FavoritePlace, Nickname)
              VALUES ('$name', '$dob', '$color', '$place', '$nickname')";
    mysqli_query($conn, $query);
}
else if ($edit) {
    $result = mysqli_query($conn, "SELECT * FROM personalinfo WHERE id = $id");
    $row = mysqli_fetch_assoc($result);

    $name = $row['Name'];
    $dob = $row['DOB'];
    $color = $row['FavoriteColor'];
    $place = $row['FavoritePlace'];
    $nickname = $row['Nickname'];
}
else if ($update) {
    $name = $_POST['name'];
    $dob = $_POST['dob'];
    $color = $_POST['color'];
    $place = $_POST['place'];
    $nickname = $_POST['nickname'];

    $query = "UPDATE personalinfo SET
        Name='$name',
        DOB='$dob',
        FavoriteColor='$color',
        FavoritePlace='$place',
        Nickname='$nickname'
        WHERE id=$id";
    mysqli_query($conn, $query);
}
else if ($delete) {
    mysqli_query($conn, "DELETE FROM personalinfo WHERE id=$id");
}

$result = mysqli_query($conn, "SELECT * FROM personalinfo");
?>

<html>
<head>
<title>Krista Agustin Wk 3 Performance Assessment</title>
</head>

<body>

<h2>Krista Agustin Wk 3 Performance Assessment</h2>

<table border="1">
<tr>
<th>Name</th>
<th>DOB</th>
<th>Favorite Color</th>
<th>Favorite Place</th>
<th>Nickname</th>
<th></th>
<th></th>
</tr>

<?php while($row = mysqli_fetch_array($result)):;?>
<tr>
<td><?php echo $row["Name"];?></td>
<td><?php echo $row["DOB"];?></td>
<td><?php echo $row["FavoriteColor"];?></td>
<td><?php echo $row["FavoritePlace"];?></td>
<td><?php echo $row["Nickname"];?></td>

<td>
<form method="POST">
<input type="submit" value="Edit" name="edit">
<input type="hidden" name="id" value="<?php echo $row["id"]; ?>">
</form>
</td>

<td>
<form method="POST">
<input type="submit" value="Delete" name="delete">
<input type="hidden" name="id" value="<?php echo $row["id"]; ?>">
</form>
</td>

</tr>
<?php endwhile; ?>
</table>

<br><br>

<form method="POST">
<input type="hidden" name="id" value="<?php echo $id; ?>">

Name: <input type="text" name="name" value="<?php echo $name; ?>"><br><br>
DOB: <input type="date" name="dob" value="<?php echo $dob; ?>"><br><br>
Favorite Color: <input type="text" name="color" value="<?php echo $color; ?>"><br><br>
Favorite Place: <input type="text" name="place" value="<?php echo $place; ?>"><br><br>
Nickname: <input type="text" name="nickname" value="<?php echo $nickname; ?>"><br><br>

<?php if (!$edit): ?>
<input type="submit" name="add" value="Add">
<?php else: ?>
<input type="submit" name="update" value="Update">
<?php endif; ?>

</form>

</body>
</html>