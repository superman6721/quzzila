<?php include_once 'helper/header.php'; ?>
<?php include_once 'getQuestion.php'; ?>
<div class="">
    <div class="quizApp border p-3 mx-auto mt-2 rounded shadow">
        <h4 class="text-center mb-2">Quzzila</h4>
        <div id="questionAndAnswer">
            <div class="question m-3 fs-5 mt-3">Question goes here.  <button id="speakBtn" class='btn border'><i class="fa-solid fa-volume-high"></i></button></div>
            <div class="choicesBox m-4 d">
                <button class="choice border rounded text-center fs-6 align-content-center 
                d-block ">AnswerOne</button>
                <button class="choice border rounded text-center fs-6 align-content-center d-block">AnswerTwo</button>
                <button class="choice border rounded text-center fs-6 align-content-center d-block">AnswerThree</button>
                <button class="choice border rounded text-center fs-6 align-content-center d-block">AnswerFour</button>
            </div>
        </div>
        <div class="btnField">
            <button class="btn btn-primary mx-auto" id='nextBtn'>Next</button>
        </div>
    </div>
</div>

<?php include_once 'helper/footer.php' ?>
<script> 
    let quizes = <?php echo json_encode($result)?>
</script>
<script src="script.js"></script>
