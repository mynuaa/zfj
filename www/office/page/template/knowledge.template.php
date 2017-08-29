<link rel="stylesheet" href="resources/css/page/knowledge.css">
<div id="content">
	<h3>知识库编辑</h3>
	<div class="scrollable">
		<table>
			<thead>
				<tr>
					<td colspan="5">
						<form action="?" class="mui-form-inline fl" style="margin:0.5em 0">
							<input type="hidden" name="page" value="knowledge">
							<input type="hidden" name="search" value="0">
							<input type="text" class="mui-form-control" name="key" placeholder="搜索问题...">
							<button type="submit" class="mui-btn" data-mui-color="primary">搜索</button>
						</form>
					</td>
				</tr>
				<tr>
					<th width="40">操作</th>
					<th>问题描述</th>
					<th>标签</th>
					<th>发布者</th>
					<th>解决方法</th>
				</tr>
			</thead>
			<tbody id="know_question">
				<? foreach ($questions as $row): ?>
				<tr id="row_<?=$row['know_id']?>">
					<td>
						<? if ($row['know_status'] == 0): ?>
						<a onclick="updateAndAccept(this)" class="green">通过</a>
						<a onclick="reject(this)" class="red">拒绝</a>
						<? else: ?>
						<a onclick="update(<?=$row['know_id']?>)" class="green">编辑</a>
						<a onclick="del(<?=$row['know_id']?>)" class="red">删除</a>
						<? endif; ?>
					</td>
					<td><?=$row['know_title']?></td>
					<td><a href="?page=knowledge&filter=0&tag=<?=$row['know_tag']?>"><?=$row['know_tag']?></a></td>
					<td><?=$row['know_uploader']?></td>
					<td><?=$row['content']?></td>
				</tr>
				<? endforeach; ?>
			</tbody>
			<tfoot>
				<tr>
					<td colspan="5"><button class="mui-btn" data-mui-color="primary" onclick="insert('question')">添加新问题</button></td>
				</tr>
			</tfoot>
		</table>
	</div>
</div>
<script src="resources/js/page/knowledge.js"></script>