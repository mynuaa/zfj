<script src="/lib/sorttable/sorttable.min.js"></script>
<div id="content">
	<h3>个人信息</h3>
	<div class="scrollable">
		<table>
			<thead>
				<th width="25%">用户名</th>
				<th width="25%">职务</th>
				<th width="25%">姓名</th>
				<th width="25%">手机</th>
			</thead>
			<tbody>
				<tr>
					<td width="25%"><?=User::$username?></td>
					<td width="25%"><?=Group::$gname?></td>
					<td width="25%"><?=User::$realname?></td>
					<td width="25%"><?=User::$mobile?></td>
				</tr>
			</tbody>
		</table>
	</div>
	<h3>服务部维修数据</h3>
	<div class="scrollable">
		<table>
			<thead>
				<tr>
					<th width="33%">今日维修总数</th>
					<th width="33%">本月维修总数</th>
					<th width="33%">第<?=$date_range?>学期维修总数</th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td><?=$dcnt?></td>
					<td><?=$mcnt?></td>
					<td><?=$scnt?></td>
				</tr>
			</tbody>
		</table>
	</div>
	<h3>服务部成员信息（点击“维修数量”或“用户评分”可排序）</h3>
	<div class="scrollable">
		<table class="sortable">
			<thead>
				<tr>
					<th class="sorttable_nosort" width="20%">用户名</th>
					<th class="sorttable_nosort" width="20%">姓名</th>
					<th class="sorttable_nosort" width="20%">手机</th>
					<th class="sort_numeric" width="20%">维修数量</th>
					<th class="sort_numeric" width="20%">用户评分</th>
				</tr>
			</thead>
			<tbody>
				<? foreach ($information as $row): ?>
				<tr>
					<td><?=$row['username']?></td>
					<td><?=$row['realname']?></td>
					<td><?=$row['mobile']?></td>
					<td><?=$row['static']['cnt']?></td>
					<td><?=sprintf("%.2f", $row['static']['avg'])?></td>
				</tr>
				<? endforeach; ?>
			</tbody>
		</table>
	</div>
</div>
