<?php 
 
  include('common-files/config.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo $title; ?></title>
  <!-- Meta Tags for SEO -->
<meta name="description" content="<?php echo $meta_desc; ?>">
<meta name="keywords" content="<?php echo $meta_keywords; ?>">
<meta name="author" content="<?php echo $meta_author; ?>">
<meta name="title" content="<?php echo $meta_title; ?>">
<meta property="og:title" content="<?php echo $meta_og_title; ?>">
<meta property="og:description" content="<?php echo $meta_og_desc; ?>">
<meta property="og:image" content="<?php echo $meta_og_image; ?>">
<meta property="og:url" content="<?php echo $meta_og_url; ?>">
<meta name="twitter:card" content="<?php echo $meta_twitter_card; ?>">
<meta name="robots" content="<?php echo $meta_robots; ?>">
<link rel="canonical" href="<?php echo $meta_canonical; ?>">  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>

<body>
<?php include "common-files/header.php";?>
  
<section class="container my-5" id="topics">
   <?php 
   
    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $tableName = "mst_subject where status=2"; // Replace with your actual table name
		$sql = "SELECT sub_id as id,sub_name,sub_desc FROM " . $tableName;
		$stmt = $conn->prepare($sql);
		$stmt->execute();

		while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
		    $f=0;
       ?>
               
     <?php 
     
      //echo $site;
        $tableName_test = "mst_test where sub_id=".$row['id']." and site='". $site."' order by test_id asc"; // Replace with your actual table name
		$sql_test = "SELECT test_id,test_name,test_desc FROM " . $tableName_test;
		$stmt_test = $conn->prepare($sql_test);
		$stmt_test->execute();
		while ($row_test = $stmt_test->fetch(PDO::FETCH_ASSOC)) {
		    
		    if($f==0){
		        $f=1;
       ?>
        <header>
    <h1><?php echo ($row['sub_name']); ?> Quiz Hub</h1>
    <p><?php echo ($row['sub_desc']); ?> .Choose a topic to test your knowledge and improve your <?php echo ($row['sub_name']); ?> skills</p>
  </header>
  <div class="grid">  
  <?php } ?>
       <div class="card">
      <h2><?php echo ($row_test['test_name']); ?></h2>
      <p><?php echo ($row_test['test_desc']); ?></p>
      
      <a href="mock-test.php?test_id=<?php echo ($row_test['test_id']); ?>&sub_name=<?php echo ($row['sub_name']); ?>&test_name=<?php echo ($row_test['test_name']); ?>">Start Quiz</a>
      <hr/>
	<a href="mcqs-questions-and-anwers.php?test_id=<?php echo ($row_test['test_id']); ?>&sub_name=<?php echo ($row['sub_name']); ?>&test_name=<?php echo ($row_test['test_name']); ?>">Learn Quiz</a>
    
    </div>
            
     <?php  
       
		} 
       echo  '</div>';
		}
		

    $conn = null; // Close the connection
    } catch(PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
        die();
    }
    ?>
 

  
    
</div>
  </div> </div>
  </section>
 
 
<?php include('common-files/footer.php'); ?>

</body>
</html>
