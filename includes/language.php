<?php
if($role==='learner'){
    $selectedLanguage = $_SESSION['user_tab_language'];
    $_SESSION['selected_language'] = $selectedLanguage;
    
}

else{
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['selected_language'])) {
    $selectedLanguage = $_POST['selected_language'];
    $_SESSION['selected_language'] = $selectedLanguage;
} else {
    $selectedLanguage = isset($_SESSION['selected_language']) ? $_SESSION['selected_language'] : 'english';
}

if (!isset($_SESSION['selected_language'])) {
    $_SESSION['selected_language'] = 'english';
}
}

if ($role !='learner') {?>
<form method="POST" class="language-selector" style="display: flex; align-items: center;">
    <!--<label for="selected_language" class="text-nowrap" style="margin-right: 10px;">Course Language:</label>-->
    <select name="selected_language" id="selected_language" onchange="this.form.submit()">
        <option value="english" <?= ($selectedLanguage === 'english') ? 'selected' : ''; ?>>English</option>
        <option value="urdu" <?= ($selectedLanguage === 'urdu') ? 'selected' : ''; ?>>Urdu</option>
        <option value="arabic" <?= ($selectedLanguage === 'arabic') ? 'selected' : ''; ?>>Arabic</option>
          
           
    </select>
</form>
<?php } ?>
<script>
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }
</script>
<style>
    .language-selector {
        display: flex;
        align-items: center;
        margin-bottom: 1rem;
        justify-content: start;
    }

    .language-selector select {
        width: 200px;
        padding: 5px 20px;
        margin: 8px 0;
        display: inline-block;
        border: 1px solid #ccc;
        border-radius: 4px;
        box-sizing: border-box;
    }

    .language-selector select:focus {
        outline: none;
        border-color: #222;
    }

    .language-selector select:hover {
        border-color: #222;
    }
</style>
