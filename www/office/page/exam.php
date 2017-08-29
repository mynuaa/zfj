<?
require_once ROOT_PATH . 'hacking.php';

if(isset($_POST['questions'])){
	$content = $_POST['questions'];
	$content = str_replace("\t", "", $content);
	$content = str_replace(" ", "", $content);
	$content = str_replace(array("\r\n", "\r", "\n"), "", $content);
	$content = str_replace("多选题", 2, $content);
	$content = str_replace("单选题", 1, $content);
	echo $content;
	$questions = explode("----", $content);
	foreach ($questions as $q) {
		$q = explode("|", $q);
		$sql = "INSERT INTO `exam_questions` (`type`, `content`, `select`, `ans`, `score`) VALUES ('{$q[0]}', '{$q[1]}', '{$q[2]}', '{$q[3]}', '{$q[4]}')";
		DB::query($sql);
	}
}
?>
<div id="content">
	<h3>知识竞赛</h3>
	<div class="scrollable">
		<table>
			<tbody>
				<tr>
					<td>
						<form action="?page=exam" method="post">
							<textarea name="questions" class="mui-form-control" rows="10" required></textarea>
							<input type="submit" value="提交" class="mui-btn" data-mui-color="primary">
						</form>
					</td>
					<td>
						<h4>题目添加格式</h4>
						<pre>题目类型|题目描述|A是-B是-C是-D是|A
		----
		题目类型|题目描述|A是-B是-C是-D是|A
		----
		…………</pre>
						<div>对于题目类型的解释：1为单选，2为多选。</div>
					</td>
				</tr>
			</tbody>
		</table>
	</div>
</div>