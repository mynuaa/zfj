<style>
	form {
		margin: 0 10px;
	}
	.form-tags > .mui-form-control {
		width: auto !important;
		display: inline-block !important;
	}
	#know_content {
		width: 100%;
		height: 60%;
	}
</style>
<div id="content">
	<h3>编辑这条知识</h3>
	<div class="scrollable">
		<form action="?action=knowledge&<?=$method?>" style="text-align:left" method="post">
			<? if (isset($_GET['type'])): ?>
			<input type="hidden" name="know_type" value="<?=($_GET['type'] == 'question' ? 0 : 1)?>">
			<? endif; ?>
			<input type="hidden" name="know_uploader" value="<?=User::$realname?>">
			<div class="mui-form-group">
				<input class="mui-form-control" type="text" name="know_title" required<?=($_GET['method'] != 'new')?" value=\"{$result['know_title']}\"":""?>>
				<label class="mui-form-floating-label">描述</label>
			</div>
			<div class="mui-form-group form-tags">
				<? $tags = DB::getAll("SELECT DISTINCT `know_tag` AS `tag_name` FROM `knowledge`"); ?>
				<select class="mui-form-control" onchange="tagSelectChange(this)">
					<? foreach ($tags as $tag): ?>
						<option value="<?=$tag['tag_name']?>"<?=(isset($result['know_tag']) && $result['know_tag'] == $tag['tag_name'] ? ' selected="selected"' : '')?>><?=$tag['tag_name']?>
						</option>
					<? endforeach; ?>
					<option value=""<?=(isset($result['know_tag']) ? '' : ' selected="selected"')?>>+ 添加新标签</option>
				</select>
				<input id="new_tag" class="mui-form-control" type="text" name="know_tag" required<?=($_GET['method'] != 'new')?" value=\"{$result['know_tag']}\"":""?> placeholder="新的标签"<?=(isset($result['know_tag']) ? ' style="opacity:0"' : '')?>>
				<label class="mui-form-label">标签</label>
			</div>
			<textarea id="know_content" name="know_content"><?=($_GET['method'] != 'new')?$result['know_content']:""?></textarea>
			<div class="mui-form-group">
				<button type="submit" class="mui-btn" data-mui-color="primary">提交</button>
			</div>
		</form>
	</div>
</div>
<script>var is_debug=<?=(defined('DEBUG') ? 1 : 0)?>;</script>
<script src="resources/ueditor/ueditor.config.js"></script>
<script src="http://my.nuaa.edu.cn/lib/ueditor/ueditor.all.min.js"></script>
<script>var ue = UE.getEditor("know_content");</script>
