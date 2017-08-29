<link rel="stylesheet" href="resources/css/page/repair.css">
<div id="content">
	<h3>等待维修</h3>
	<div class="scrollable">
		<table>
			<thead>
				<tr>
					<th width="95">编号</th>
					<th width="98">操作</th>
					<th width="120">学号</th>
					<th>手机</th>
					<th>邮箱</th>
					<th>电脑品牌</th>
					<th>问题</th>
					<th>添加时间</th>
				</tr>
			</thead>
			<tbody>
				<tr v-if="loading">
					<td colspan="9">数据加载中……</td>
				</tr>
				<tr v-for="record in records" track-by="$index"
					v-bind:class="{
						'from_wechat': record.manual == 0,
						'prepare': prepareRepair.record_id == record.record_id
					}">
					<td>{{record.record_id}}</td>
					<td v-if="prepareRepair.record_id == 0">
						<a v-on:click="start(record.record_id)" class="blue"><i class="fa fa-wrench" title="开始维修"></i></a>
						<a v-on:click="refuse(record.record_id)" class="red"><i class="fa fa-ban" title="拒绝维修"></i></a>
					</td>
					<td v-if="prepareRepair.record_id != 0">
						<a><i class="fa fa-wrench"></i></a>
						<a><i class="fa fa-ban"></i></a>
					</td>
					<td title="{{record.stu_num}}">{{record.stu_num}}</td>
					<td title="{{record.user_mobile}}">{{record.user_mobile}}</td>
					<td title="{{record.email}}">{{record.email}}</td>
					<td title="{{record.oem}}">{{record.oem}}</td>
					<td title="{{record.prob}}">{{record.prob}}</td>
					<td title="{{record.add_time}}">{{record.add_time}}</td>
				</tr>
			</tbody>
			<tfoot>
				<tr v-if="prepareRepair.record_id == 0">
					<td>-</td>
					<td><button type="button" class="mui-btn" data-mui-color="primary" v-on:click="newrecord()">添加</button></td>
					<td><input class="mui-form-control" type="text" name="stu_num" placeholder="学号" v-model="newRecord.stu_num"></td>
					<td><input class="mui-form-control" type="tel" name="user_mobile" placeholder="手机" v-model="newRecord.user_mobile"></td>
					<td><input class="mui-form-control" type="email" name="email" placeholder="邮箱" v-model="newRecord.email"></td>
					<td><input class="mui-form-control" type="text" name="oem" placeholder="电脑品牌" v-model="newRecord.oem"></td>
					<td><input class="mui-form-control" type="text" name="prob" placeholder="问题" v-model="newRecord.prob"></td>
					<td>-</td>
				</tr>
				<tr v-if="prepareRepair.record_id != 0">
					<td colspan="2">
						<button type="button" class="mui-btn" data-mui-color="danger" v-on:click="cancelstart()">取消</button>
						<button type="button" class="mui-btn" data-mui-color="primary" v-on:click="dostart()">确定</button>
					</td>
					<td>请选择维修人员:</td>
					<td colspan="5">
						<select class="mui-form-control" v-model="prepareRepair.fwb_name">
							<option v-for="member in members" value="{{member}}">{{member}}</option>
						</select>
					</td>
				</tr>
			</tfoot>
		</table>
	</div>
	<h3>正在维修</h3>
	<div class="scrollable">
		<table>
			<thead>
				<tr>
					<th width="50">编号</th>
					<th width="60">操作</th>
					<th width="124">学号</th>
					<th>手机</th>
					<th>邮箱</th>
					<th>电脑品牌</th>
					<th>问题</th>
					<th>维修者</th>
					<th>开始时间</th>
				</tr>
			</thead>
			<tbody id="processing">
				<tr v-for="record in processing" track-by="$index"
					v-bind:class="{
						'from_wechat': record.manual == 0,
						'prepare': prepareFinish.record_id == record.record_id
					}">
					<td>{{record.record_id}}</td>
					<td v-if="prepareFinish.record_id == 0">
						<a v-on:click="finish(record.record_id)" class="green"><i class="fa fa-check" title="结束维修"></i></a>
						<a v-on:click="giveup(record.record_id)" class="red"><i class="fa fa-remove" title="放弃维修"></i></a>
					</td>
					<td v-if="prepareFinish.record_id != 0">
						<a><i class="fa fa-check" title="结束维修"></i></a>
						<a><i class="fa fa-remove" title="放弃维修"></i></a>
					</td>
					<td title="{{record.stu_num}}">{{record.stu_num}}</td>
					<td title="{{record.user_mobile}}">{{record.user_mobile}}</td>
					<td title="{{record.email}}">{{record.email}}</td>
					<td title="{{record.oem}}">{{record.oem}}</td>
					<td title="{{record.prob}}">{{record.prob}}</td>
					<td title="{{record.fwb_name}}">{{record.fwb_name}}</td>
					<td title="{{record.start_time}}">{{record.start_time}}</td>
				</tr>
			</tbody>
			<tfoot>
				<tr v-if="prepareFinish.record_id != 0">
					<td colspan="3">
						<button type="button" class="mui-btn" data-mui-color="danger" v-on:click="cancelfinish()">取消</button>
						<button type="button" class="mui-btn" data-mui-color="primary" v-on:click="dofinish()">结束维修</button>
					</td>
					<td colspan="6">
						<input type="text" class="mui-form-control" v-model="prepareFinish.method" placeholder="在这里填写维修方法……">
					</td>
				</tr>
				<tr v-if="prepareFinish.record_id == 0">
					<td colspan="3">
						<button type="button" class="mui-btn" disabled>取消</button>
						<button type="button" class="mui-btn" disabled>结束维修</button>
					</td>
					<td colspan="6">
						<input type="text" class="mui-form-control" placeholder="请点击某一行左边的“结束维修”符号……" disabled>
					</td>
				</tr>
			</tfoot>
		</table>
	</div>
	<h3 id="a_history">历史记录</h3>
	<div class="scrollable">
		<form action="?" method="get">
			<table cellpadding="2">
				<thead><tr><th style="line-height:48px" colspan="12"><?=$pager?></th></tr></thead>
				<tbody>
					<tr><th>学号</th><th>手机</th><th>邮箱</th><th>电脑品牌</th><th>问题</th><th>维修者</th><th>开始时间</th><th>结束时间</th><th>处理方法</th><th>用户反馈</th><th>评分</th></tr>
					<? foreach ($history as $row): ?>
						<tr <?=(($row['manual'] == 1) ? '' : "class='from_wechat'")?>>
						<td title="<?=$row['stu_num']?>"><?=$row['stu_num']?></td>
						<td title="<?=$row['user_mobile']?>"><?=$row['user_mobile']?></td>
						<td title="<?=$row['email']?>"><?=$row['email']?></td>
						<td title="<?=$row['oem']?>"><?=$row['oem']?></td>
						<td title="<?=$row['prob']?>"><?=$row['prob']?></td>
						<td title="<?=$row['fwb_name']?>"><?=$row['fwb_name']?></td>
						<td title="<?=$row['start_time']?>"><?=$row['start_time']?></td>
						<td title="<?=$row['end_time']?>"><?=$row['end_time']?></td>
						<td title="<?=$row['method']?>"><?=$row['method']?></td>
						<td title="<?=$row['feedback']?>"><?=$row['feedback']?></td>
						<td class="score s<?=$row['grade']?>"><?=$row['grade']?></td>
						</tr>
					<? endforeach; ?>
				</tbody>
				<tfoot>
					<tr>
						<td><input class="mui-form-control" type="text" name="stu_num" placeholder="学号"></td>
						<td><input class="mui-form-control" type="tel" name="user_mobile" placeholder="手机"></td>
						<td><input class="mui-form-control" type="email" name="email" placeholder="邮箱"></td>
						<td>-</td>
						<td>-</td>
						<td><input class="mui-form-control" type="text" name="fwb_name" placeholder="维修者"></td>
						<td colspan="5">
							<input type="hidden" name="page" value="repair">
							<button type="submit" class="mui-btn" data-mui-color="primary">搜索</button>
							<button type="reset" class="mui-btn" data-mui-color="danger" onclick="window.location.href='?page=repair'">取消过滤</button>
						</td>
					</tr>
				</tfoot>
			</table>
		</form>
	</div>
</div>
<script src="resources/js/page/repair.js"></script>
