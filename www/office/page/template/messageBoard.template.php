<div id="content">
	<h3>消息列表</h3>
	<div class="scrollable">
		<table>
			<thead>
				<tr><th>操作</th><th>昵称</th><th>内容</th><th>时间</th></tr>
			</thead>
			<tbody>
				<? foreach ($messages as $row): ?>
				<tr>
					<td><a class="green" onclick="reply(<?=$row['msg_id']?>,'<?=$row['msg_username']?>','<?=$row['msg_openid']?>')">回复</a></td>
					<td title="<?=$row['msg_username']?>"><?=$row['msg_username']?></td>
					<td title="<?=$row['msg_content']?>"><?=$row['msg_content_show']?></td>
					<td title="<?=$row['msg_date']?>"><?=$row['msg_date']?></td>
				</tr>
				<? endforeach; ?>
			</tbody>
		</table>
	</div>
</div>
<script src="resources/js/page/messageBoard.js"></script>
