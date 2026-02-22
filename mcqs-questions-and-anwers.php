
<?php 
 
  include('common-files/config.php');
?>

<?php 
 $sub_name=$_GET['sub_name'];
 $test_name=$_GET['test_name'];
 
 
?>

	<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo $site; ?> – MCQs, Mock Tests | <?php echo $sub_name; ?> <?php echo $test_name; ?></title>
  <meta name="description" content="<?php echo $site; ?> offers <?php echo $sub_name; ?>, <?php echo $test_name; ?>, MCQs, mock tests, practice papers, competitive exam prep, and educational resources for students and job seekers.">
  <meta name="keywords" content="MCQs, mock tests, practice papers, competitive exams, government jobs, tech tutorials,<?php echo $sub_name; ?>,<?php echo $test_name; ?>">
  <meta property="og:title" content="<?php echo $meta_og_title; ?>">
<meta property="og:description" content="<?php echo $meta_og_desc; ?>">
<meta property="og:image" content="<?php echo $meta_og_image; ?>">
<meta property="og:url" content="<?php echo $meta_og_url; ?>">
<meta name="twitter:card" content="<?php echo $meta_twitter_card; ?>">
<meta name="robots" content="<?php echo $meta_robots; ?>">
<link rel="canonical" href="<?php echo $meta_canonical; ?>">  

  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">

  <style>  
    .answer {
      display: none;
      color: green;
      margin-top: 8px;
    }
    </style>
 
  <script>
    function toggleAnswer(id) {
      const answer = document.getElementById(id);
      answer.style.display = answer.style.display === "none" ? "block" : "none";
    }
  </script>
</head>
<body>
  



  

  

<?php include "common-files/header.php"; ?>
	<header>
    <h1><?php echo $_GET['sub_name']; ?> MCQ Quiz Hub</h1>
    <h2><?php echo $_GET['test_name']; ?></h2>
    <p>Choose a topic to test your knowledge and improve your <?php echo $_GET['sub_name']; ?> skills</p>
  </header>
<section class="container my-5" id="topics">
  <div class="grid">
    <div class="card">

  <div>
  
    <?php 
 try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $tableName = "mst_question where test_id=".$_GET['test_id']; // Replace with your actual table name
		$sql = "SELECT que_id,que_desc,ans1,ans2,ans3,ans4,true_ans FROM " . $tableName;
		$stmt = $conn->prepare($sql);
		$stmt->execute();

		while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
			$que_id=$row['que_id']; 
       ?>
          
 
     
     <div class="question">
      <p><strong><?php echo ($row['que_desc']); ?></strong></p>
      <label>1.<input type="radio" name="ans"> <?php echo ($row['ans1']); ?></label><br>
      <label>2.<input type="radio" name="ans"> <?php echo ($row['ans2']); ?></label><br>
      <label>3.<input type="radio" name="ans"> <?php echo ($row['ans3']); ?></label><br>
      <label>4.<input type="radio" name="ans"> <?php echo ($row['ans4']); ?></label><br>
      <button onclick="toggleAnswer('ans<?php echo $que_id; ?>')">Show/Hide Answer</button>
      <div id="ans<?php echo $que_id; ?>" class="answer">✅ Correct Answer: <?php echo ($row['true_ans']); ?></div>
    </div>
  <?php 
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
