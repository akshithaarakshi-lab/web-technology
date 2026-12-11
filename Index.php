<?php
//----------Server-sidehandling(PHP) ----------
$errors=[];
$data = ["name"=>"","email"=>"","phone"=>"","dob"=>"","gender"=>"","course"=>"","notes"=>""];
$submitted = false;


functionclean($v){returnhtmlspecialchars(trim($v),ENT_QUOTES, 'UTF-8');}


if($_SERVER["REQUEST_METHOD"]==="POST") {
foreach($data as$key=> $_){
$data[$key]=clean($_POST[$key]??"");
}
if($data["name"] ==="")	$errors[]="Fullnameisrequired.";
if(!filter_var($_POST["email"]??"",FILTER_VALIDATE_EMAIL))$errors[]="Enter a valid email address.";
if (!preg_match('/^[0-9]{10}$/', $_POST["phone"] ?? ""))	$errors[]="Phonenumber must be 10 digits.";
if($data["course"]==="")	$errors[]="Pleaseselecta course.";


if(!$errors){
$submitted=true;
//Saveeveryapplicationtoatextfile(kept outsidethepublicweb folder)
$file=sys_get_temp_dir(). "/applications.txt";
$entry=date("Y-m-dH:i:s") . "|".implode("|", $data)."\n"; file_put_contents($file, $entry, FILE_APPEND | LOCK_EX);
 
}
}
?>
<!DOCTYPEhtml>
<htmllang="en">
<head>
<metacharset="UTF-8">
<metaname="viewport"content="width=device-width,initial-scale=1.0">
<title>OnlineApplicationForm</title>
<linkrel="stylesheet"href="style.css">
<scriptsrc="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<scriptdefersrc="script.js"></script>
</head>
<body>
<mainclass="wrap">
<h1>OnlineApplicationForm</h1>
<pclass="sub">Fillin yourdetailsandpresssubmit.Fieldsmarked*arerequired.</p>


<?phpif($errors):?>
<divclass="alerterror"role="alert">
<ul><?phpforeach($errorsas$e)echo "<li>$e</li>";?></ul>
</div>
<?phpendif;?>


<?phpif($submitted):?>
<divclass="alert success"role="status">Applicationsubmittedsuccessfully!</div>
<sectionclass="result"id="result">
<h2>Yoursubmitteddetails</h2>
<dl>
<dt>Name</dt><dd><?=$data["name"] ?></dd>
 
<dt>Email</dt><dd><?=$data["email"]?></dd>
<dt>Phone</dt><dd><?=$data["phone"]?></dd>
<dt>Dateofbirth</dt><dd><?= $data["dob"]?: "-"?></dd>
<dt>Gender</dt><dd><?=$data["gender"]?:"-"?></dd>
<dt>Course</dt><dd><?=$data["course"]?></dd>
<dt>Notes</dt><dd><?=$data["notes"]?:"-"?></dd>
</dl>
<buttontype="button"class="btnalt"id="printBtn">Print</button>
<aclass="btnalt"href="index.php">Newapplication</a>
</section>
<?phpelse:?>
<formmethod="POST"id="appForm"novalidate>
<labelfor="name">Fullname*</label>
<inputtype="text"id="name"name="name"value="<?=$data["name"]?>"required>
<spanclass="err"data-for="name"></span>


<labelfor="email">Emailaddress*</label>
<inputtype="email"id="email"name="email"value="<?=$data["email"]?>"required>
<spanclass="err"data-for="email"></span>


<labelfor="phone">Phonenumber*</label>
<inputtype="tel"id="phone"name="phone"maxlength="10"value="<?=$data["phone"]
?>"required>
<spanclass="err"data-for="phone"></span>


<labelfor="dob">Dateofbirth</label>
<inputtype="date"id="dob"name="dob"value="<?=$data["dob"]?>">


<fieldset>
<legend>Gender</legend>
 
<labelclass="inline"><inputtype="radio"name="gender"value="Female">Female</label>
<labelclass="inline"><inputtype="radio"name="gender"value="Male">Male</label>
<labelclass="inline"><inputtype="radio"name="gender"value="Other">Other</label>
</fieldset>


<labelfor="course">Course*</label>
<selectid="course"name="course"required>
<optionvalue="">Choosea course</option>
<?phpforeach(["BCA","BBA","B.Com","Engineering"]as$c): ?>
<optionvalue="<?=$c?>"<?=$data["course"] ===$c?"selected":""?>><?=$c
?></option>
<?phpendforeach;?>
</select>
<spanclass="err"data-for="course"></span>


<labelfor="notes">Additionalnotes<smallid="count">0/200</small></label>
<textareaid="notes"name="notes"rows="4"maxlength="200"><?=$data["notes"]
?></textarea>


<buttontype="submit"class="btn">Submit application</button>
</form>
<?phpendif;?>
</main>
</body>
</html>
