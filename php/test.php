<? 
echo "<h2>test.php</h2>";
echo "This is a test file.";

include("a.php");
include("b.php");
include_once("a.php");

require_once("b.php");
require("b.php");