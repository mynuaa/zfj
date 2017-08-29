<div id="content">
	<h3>露天KTV已报名歌曲</h3>
	<div class="scrollable">
		<div id="songs" class="scrollable">
			<table>
				<thead>
					<tr>
						<th>歌曲名</th>
						<th>歌手</th>
						<th>歌曲描述</th>
						<th>报名日期</th>
					</tr>
				</thead>
				<tbody>
					<? foreach ($result as $row): ?>
					<tr>
						<td><?=$row['musicname']?></td>
						<td><?=$row['singer']?></td>
						<td><?=$row['description']?></td>
						<td><?=$row['time']?></td>
					</tr>
					<? endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
<!-- <script src="resources/js/page/ktv.js"></script> -->
