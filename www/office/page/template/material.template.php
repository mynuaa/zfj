<link rel="stylesheet" href="resources/css/page/material.css">
<div id="content">
	<h3>物资信息</h3>
		<div class="scrollable">
			<table>
				<thead>
					<tr>
						<th>操作</th>
						<th>物资</th>
						<th>可外借</th>
						<th>数量</th>
						<th>附属物</th>
						<th>价值</th>
						<th>租金</th>
						<th>押金</th>
						<th>备注</th>
						<th>消耗品</th>
					</tr>
				</thead>
				<tbody>
					<tr v-if="loading">
						<td colspan="10">数据加载中……</td>
					</tr>
					<tr v-for="material in materials | orderBy 'order'" track-by="$index"
						v-bind:class="{ 'tr-editing': editing[material.id] }">
						<td v-if="!editing[material.id]" class="nowrap">
							<a v-on:click="edit(material.id)" class="blue"><i class="fa fa-pencil" title="编辑物资"></i></a>
							<a v-on:click="del(material.id)" class="red"><i class="fa fa-trash" title="删除物资"></i></a>
						</td>
						<td v-if="!editing[material.id]">{{material.name}}</td>
						<td v-if="!editing[material.id]"><i class="fa fa-check" v-if="material.can_borrow == 1"></i></td>
						<td v-if="!editing[material.id]">{{material.count}}</td>
						<td v-if="!editing[material.id]">{{material.append}}</td>
						<td v-if="!editing[material.id]">{{material.value}}</td>
						<td v-if="!editing[material.id]">{{material.rental}}</td>
						<td v-if="!editing[material.id]">{{material.deposit}}</td>
						<td v-if="!editing[material.id]">{{material.note}}</td>
						<td v-if="!editing[material.id]"><i class="fa fa-check" v-if="material.consumables == 1"></i></td>
						<td v-if="editing[material.id]" class="nowrap">
							<a v-on:click="canceledit(material.id)"><i class="fa fa-times" title="取消编辑"></i></a>
							<a v-on:click="doedit(material.id)" class="green"><i class="fa fa-check" title="完成编辑"></i></a>
						</td>
						<td v-if="editing[material.id]">
							<input class="mui-form-control" type="text" v-model="material.rev_name">
						</td>
						<td v-if="editing[material.id]">
							<input class="mui-form-control" type="checkbox" v-model="material.rev_can_borrow">
						</td>
						<td v-if="editing[material.id]">
							<input class="mui-form-control" type="number" v-model="material.rev_count">
						</td>
						<td v-if="editing[material.id]">
							<input class="mui-form-control" type="text" v-model="material.rev_append">
						</td>
						<td v-if="editing[material.id]">
							<input class="mui-form-control" type="number" v-model="material.rev_value">
						</td>
						<td v-if="editing[material.id]">
							<input class="mui-form-control" type="number" v-model="material.rev_rental">
						</td>
						<td v-if="editing[material.id]">
							<input class="mui-form-control" type="number" v-model="material.rev_deposit">
						</td>
						<td v-if="editing[material.id]">
							<input class="mui-form-control" type="text" v-model="material.rev_note">
						</td>
						<td v-if="editing[material.id]">
							<input class="mui-form-control" type="checkbox" v-model="material.rev_consumables">
						</td>
					</tr>
				</tbody>
				<tfoot>
					<tr>
						<td><button type="button" class="mui-btn" data-mui-color="primary" v-on:click="add()">添加</button></td>
						<td><input class="mui-form-control" type="text" v-model="newmaterial.name"></td>
						<td><input class="mui-form-control" type="checkbox" v-model="newmaterial.can_borrow"></td>
						<td><input class="mui-form-control" type="number" min="0" v-model="newmaterial.count"></td>
						<td><input class="mui-form-control" type="text" v-model="newmaterial.append"></td>
						<td><input class="mui-form-control" type="number" min="0" v-model="newmaterial.value"></td>
						<td><input class="mui-form-control" type="number" min="0" v-model="newmaterial.rental"></td>
						<td><input class="mui-form-control" type="number" min="0" v-model="newmaterial.deposit"></td>
						<td><input class="mui-form-control" type="text" v-model="newmaterial.note"></td>
						<td><input class="mui-form-control" type="checkbox" v-model="newmaterial.consumables"></td>
					</tr>
				</tfoot>
			</table>
		</div>
	<h3 id="a_history">预约情况</h3>
	<div class="scrollable">
		<table cellpadding="2">
			<thead>
				<tr>
					<th class="pager" colspan="12"><c-pager></c-pager></th>
				</tr>
				<tr>
					<th>状态</th>
					<th>操作</th>
					<th>物资名称</th>
					<th>数量</th>
					<th>起始时间</th>
					<th>结束时间</th>
					<th>预约组织/个人</th>
					<th>联系方式</th>
					<th>抵押物</th>
					<th>申请时间</th>
					<th>最后处理人</th>
					<th>备注 *</th>
				</tr>
			</thead>
			<tbody>
				<tr v-for="record in records | orderBy 'order'" class="{{ getRecordClass(record.id) }}">
					<td>{{{getStatusText(record.status)}}}</td>
					<td v-if="record.status == '0'">
						<a v-on:click="allow(record.id)" title="同意预约"><i class="fa fa-check green"></i></a>
						<a v-on:click="reject(record.id)" title="拒绝预约"><i class="fa fa-ban red"></i></a>
					</td>
					<td v-if="record.status == '1'">
						<a v-on:click="take(record.id)" title="取走物品" v-if="!editrecord[record.id]"><i class="fa fa-sign-out"></i></a>
						<a v-on:click="canceltake(record.id)" title="取消操作" v-if="editrecord[record.id]"><i class="fa fa-times"></i></a>
						<a v-on:click="dotake(record.id)" title="确认取走" v-if="editrecord[record.id]"><i class="fa fa-check green"></i></a>
					</td>
					<td v-if="['2', '-3'].indexOf(record.status) >= 0">
						<a v-on:click="giveback(record.id)" title="确认归还"><i class="fa fa-angellist"></i></a>
					</td>
					<td v-if="['0', '1', '2', '-3'].indexOf(record.status) == -1">-</td>
					<td>{{record.name}}</td>
					<td>{{record.count}}</td>
					<td>{{record.time_start}}</td>
					<td>{{record.time_end}}</td>
					<td>{{record.department}}</td>
					<td>{{record.person}}</td>
					<td v-if="!editrecord[record.id]">{{record.pawn}}</td>
					<td v-if="editrecord[record.id]">
						<input type="text" class="mui-form-control" v-model="record.rev_pawn">
					</td>
					<td>{{record.ordered_time}}</td>
					<td>{{record.handler}}</td>
					<td v-if="!editrecord[record.id]">{{record.comment}}</td>
					<td v-if="editrecord[record.id]">
						<input type="text" class="mui-form-control" v-model="record.rev_comment">
					</td>
				</tr>
			</tbody>
			<tfoot>
				<tr>
					<form action="?" method="get">
						<input type="hidden" name="page" value="material">
						<td colspan="2">
							<select name="status" class="mui-form-control">
								<option value="">全部</option>
								<? foreach ($status_select as $key => $value): ?>
								<option value="<?=$key?>" <?=($value[1] ? ' selected' : '')?>><?=$value[0]?></option>
								<? endforeach; ?>
							</select>
						</td>
						<td><input class="mui-form-control" type="text" name="name"></td>
						<td><input class="mui-form-control" type="number" name="count"></td>
						<td><input class="mui-form-control" type="date" name="time_start"></td>
						<td><input class="mui-form-control" type="date" name="time_end"></td>
						<td><input class="mui-form-control" type="text" name="department"></td>
						<td><input class="mui-form-control" type="text" name="person"></td>
						<td>-</td>
						<td>-</td>
						<td><input class="mui-form-control" type="text" name="handler"></td>
						<td colspan="2">
							<button type="submit" class="mui-btn" data-mui-color="primary">搜索</button>
							<button type="button" class="mui-btn" data-mui-color="danger" onclick="location.href='?page=material'">取消过滤</button>
						</td>
					</form>
				</tr>
			</tfoot>
		</table>
	</div>
</div>
<script src="resources/js/page/material.js"></script>
