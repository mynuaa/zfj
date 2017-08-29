<?

require_once ROOT_PATH . 'hacking.php';

?>
<script src="/lib/sorttable/sorttable.min.js"></script>
<div id="content">
	<h3>基本信息</h3>
	<div class="scrollable">
		<table>
			<thead>
				<th width="33%">用户名</th>
				<th width="33%">姓名</th>
				<th width="33%">手机</th>
			</thead>
			<tbody>
				<tr>
					<td width="33%"><?=User::$username?></td>
					<td width="33%"><?=User::$realname?></td>
					<td width="33%"><?=User::$mobile?></td>
				</tr>
			</tbody>
		</table>
	</div>
	<?
	$sql = "SELECT COUNT(*) AS `cnt`
		FROM `repair_record`
		WHERE `status` = 2";
	$cnt = DB::getOne($sql, 'cnt');
	?>
	<h3>服务部统计信息</h3>
	<div class="scrollable">
		<table>
			<thead><tr><th width="50%">维修总数</th></tr></thead>
			<tbody><tr><td><?=$cnt?></td></tr></tbody>
		</table>
	</div>
	<h3>成员排行（点击“维修数量”或“用户评分”可排序）</h3>
	<div class="scrollable">
		<table class="sortable">
			<thead>
				<tr>
					<th class="sorttable_nosort">用户名</th>
					<th class="sorttable_nosort">姓名</th>
					<th class="sorttable_nosort">手机</th>
					<th class="sort_numeric">维修数量</th>
					<th class="sort_numeric">用户评分</th>
				</tr>
			</thead>
			<tbody>
				<?
				// 通过月份来判断是第几学期
				$month = date('m');
				if ($month >= 9 || $month == 1)
					$sql_range = "DATE(`end_time`) >= DATE(CONCAT(YEAR(CURDATE()),'-09-01')) AND DATE(`end_time`) <= DATE(CONCAT(YEAR(CURDATE())+1,'-01-31'))";
				else
					$sql_range = "DATE(`end_time`) >= DATE(CONCAT(YEAR(CURDATE()),'-02-01')) AND DATE(`end_time`) <= DATE(CONCAT(YEAR(CURDATE()),'-06-30'))";
				// 获取维修记录
				$mask = 0xffff | D_FW;
				$sql = "SELECT * FROM `user` WHERE `group` & {$mask} != 0 ORDER BY `group`";
				$list = DB::getAll($sql);
				foreach ($list as $row) {
					// 查找每个人该学期的维修数量
					$sql = "SELECT COUNT(*) AS `cnt`, AVG(`grade`) AS `avg`
						FROM `repair_record`
						WHERE `fwb_name` = '{$row['realname']}'
						AND `status` = 2 AND $sql_range";
					$static = DB::getOne($sql);
					$cnt = $static['cnt'];
					$avg = $static['avg'];
					echo "<tr>";
						echo "<td>" . $row['username'] . "</td>";
						echo "<td>" . $row['realname'] . "</td>";
						echo "<td>" . $row['mobile'] . "</td>";
						echo "<td>" . $cnt . "</td>";
						echo "<td>" . $avg . "</td>";
					echo "</tr>";
				}
				?>
			</tbody>
		</table>
	</div>
</div>
