<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="icon" type="image/x-icon" href="favicon.ico">


<td>
    <a href="view_student.php?id=<?php echo $row['id']; ?>">View</a> |
    <a href="delete_student.php?id=<?php echo $row['id']; ?>" 
       onclick="return confirm('Are you sure you want to delete this student?');"
       style="color:red;">Delete</a>
</td>
