<script src="/lib/sorttable/sorttable.min.js"></script>
<script src="resources/js/page/joinus.js"></script>
<style>
	.accepted { background: #2ECC71; }
	.rejected { background: #E74C3C; }
	.accepted td, .rejected td { color: #FFF !important; }
	.form_l, .form_r { margin: 4px 0; }
</style>
<div id="content">
	<h3>报名信息</h3>
	<div class="scrollable">
		<form action="." method="get" style="margin-top:0">
			<input type="hidden" name="page" value="joinus">
			<table class="sortable">
				<thead>
					<tr>
						<th class="sorttable_nosort">操作</th>
						<th class="sorttable_nosort">姓名</th>
						<th class="sorttable_nosort">部门</th>
						<th class="sorttable_nosort">QQ</th>
						<th class="sort_numeric">学号</th>
						<th class="sorttable_nosort">专业</th>
						<th class="sort_numeric">手机</th>
						<th class="sorttable_nosort">详情</th>
					</tr>
				</thead>
				<tbody>
					<? foreach ($information as $value): ?>
						<? if (preg_match('/' . $_GET['dep'] . '拒绝/', $value['join_status'])): ?>
						<tr id="joinus_<?=$value['join_id']?>" class="rejected">
						<? elseif (preg_match('/' . $_GET['dep'] . '通过/', $value['join_status'])): ?>
						<tr id="joinus_<?=$value['join_id']?>" class="accepted">
						<? else: ?>
						<tr id="joinus_<?=$value['join_id']?>">
						<? endif; ?>
							<td>
								<a href="javascript:accept(<?=$value['join_id']?>,'<?=$_GET['dep']?>','<?=$value['join_name']?>')" class="green">通过</a>
								<a href="javascript:reject(<?=$value['join_id']?>,'<?=$_GET['dep']?>','<?=$value['join_name']?>')" class="red">拒绝</a>
							</td>
							<td><?=$value['join_name']?></td>
							<td><?=$_GET['dep']?></td>
							<td><?=$value['join_qq']?></td>
							<td><?=$value['join_stu_num']?></td>
							<td><?=$value['join_major']?></td>
							<td><?=$value['join_mobile']?></td>
							<td><a href="javascript:open_detail(<?=$value['join_id']?>)" class="blue">点击查看</a></td>
						</tr>
					<? endforeach; ?>
				</tbody>
				<tfoot>
					<tr>
						<td>
							<select name="join_status" class="mui-form-control fullwidth">
								<option value="all">全部</option>
								<option value="undeterminated">未确定</option>
								<option value="accepted">已通过</option>
								<option value="rejected">已拒绝</option>
							</select>
						</td>
						<td><input type="text" class="mui-form-control fullwidth" name="join_name"></td>
						<td>
							<select name="dep" class="mui-form-control">
								<option>请选择部门（总人数：<?=$cnts['total']?>人）</option>
								<? foreach ($GLOBALS['role']['department'] as $value): ?>
								<option value="<?=$value?>"<? if (isset($_GET['dep']) && $_GET['dep'] == $value) echo ' selected="selected"'; ?>><?=$value?>（人数：<?=$cnts[$value]?>）</option>
								<? endforeach; ?>
							</select>
						</td>
						<td><input type="number" class="mui-form-control fullwidth" name="join_qq"></td>
						<td><input type="text" class="mui-form-control fullwidth" name="join_stu_num"></td>
						<td><input type="text" class="mui-form-control fullwidth" name="join_major"></td>
						<td><input type="text" class="mui-form-control fullwidth" name="join_mobile"></td>
						<td><button type="submit" class="mui-btn fullwidth" data-mui-color="primary">搜索</button></td>
					</tr>
				</tfoot>
			</table>
		</form>
	</div>
</div>
