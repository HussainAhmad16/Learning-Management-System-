<?php
if(!empty($_FILES)){
  echo "OK size=".$_FILES["f"]["size"];
}else{
  echo "<form method=post enctype=multipart/form-data>
  <input type=file name=f><button>go</button></form>";
}
