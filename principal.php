<?php
session_start();
if ($_SESSION['role'] != 'Admin') {
    header("Location: ../login.php"); exit;
}

include "../DB_connection.php";
include "data/principal.php";

$principals = getAllPrincipals($conn);
?>
<table>
  <tr>
    <th>#</th><th>Name</th><th>Qualification</th><th>Email</th><th>Action</th>
  </tr>
  <?php foreach ($principals as $i => $p) { ?>
  <tr>
    <td><?=($i+1)?></td>
    <td><?=$p['fname']?> <?=$p['lname']?></td>
    <td><?=$p['qualification']?></td>
    <td><?=$p['email_address']?></td>
    <td>
      <a href="principal-edit.php?principal_id=<?=$p['principal_id']?>">Edit</a>
      <a href="principal-delete.php?principal_id=<?=$p['principal_id']?>">Delete</a>
    </td>
  </tr>
  <?php } ?>
</table>
