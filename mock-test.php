<?php 
 
  include('common-files/config.php');
?>

<?php 
 $sub_name=$_GET['sub_name'];
 $test_name=$_GET['test_name'];
 $questions=[];
 
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title><?php echo $site; ?> – MCQs, Mock Tests | <?php echo $sub_name; ?> <?php echo $test_name; ?> </title>
  <meta name="description" content="<?php echo $site; ?> offers <?php echo $sub_name; ?> <?php echo $test_name; ?>,MCQs, mock tests, practice papers, competitive exam prep, and educational resources for students and job seekers.">
  <meta name="keywords" content="MCQs,,mock tests, practice papers, competitive exams, government jobs, tech tutorials,<?php echo $sub_name; ?>, <?php echo $test_name; ?>">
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
// Define questions
$questions = [];


?>
  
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
			$questions_a = [];
			$questions_a["question"]=($row['que_desc']);
			
			$options = array();

			array_push($options,($row['ans1']));
			array_push($options,($row['ans2']));
			array_push($options,($row['ans3']));
			array_push($options,($row['ans4']));
			
			$questions_a["options"]=$options;
			$questions_a["answer"]=$row['true_ans'];
			array_push($questions,$questions_a);
			
       ?>
<?php 
		}
		

    $conn = null; // Close the connection
    } catch(PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
        die();
    }
    
?>
<?php 
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $score = 0;
    foreach ($questions as $index => $q) {
        if (isset($_POST["q$index"]) && $_POST["q$index"] == $q['answer']) {
            $score++;
        }
    }
    echo "<h2>Test Result</h2>";
    echo "<p>You scored $score out of " . count($questions) . ".</p>";
    echo "<a href=''>Try Again</a>";
    ?>
    </div>
  </div> </div>
  </section>
  

<?php include('common-files/footer.php'); ?>
</body>
</html>
<?php 
    exit;
		}
	?>
 <form method="post">
        <?php 
       // print_r($questions);
       // echo '<hr/>';
        foreach ($questions as $index => $q) { 
			// echo $index
			 ?>
            <div class="question">
                <strong><?php echo ($index+1) . ". " . $q['question']; ?></strong><br>
                <?php foreach ($q['options'] as $optIndex => $option) { ?>
                    <label>
                        <input type="radio" name="q<?php echo $index; ?>" value="<?php echo $optIndex+1; ?>">
                        <?php echo ($option); ?>
                    </label><br>
                <?php } ?>
            </div>
      <?php } ?>
        <button type="submit">Submit</button>
       
  
    </form>
    
	
	</div>
  </div> </div>
  </section>
  

<?php include('common-files/footer.php'); ?>
</body>
</html>
