<div id="content">
	<h3>纸飞机管理团队成员</h3>
	<div class="scrollable">
		<div id="members" class="scrollable">
			<table>
				<thead>
					<tr>
<? if (Group::is(D_MS)): ?>
						<th>操作</th>
<? endif; ?>
						<th>纸飞机ID</th>
						<th>职务</th>
						<th>姓名</th>
						<th>手机</th>
					</tr>
				</thead>
				<tbody>
					<tr v-if="loading">
						<td colspan="5">数据加载中……</td>
					</tr>
					<tr v-for="member in members | orderBy 'group'" track-by="$index"
						v-bind:class="{ 'tr-editing': editing[member.user_id] }">
						<td v-if="can_edit && !editing[member.user_id]">
							<a class="blue" v-on:click="edituser(member.user_id)"><i class="fa fa-pencil"></i></a>
							<a class="red" v-on:click="deluser(member.user_id)"><i class="fa fa-trash"></i></a>
						</td>
						<td v-if="!editing[member.user_id]">{{member.username}}</td>
						<td v-if="!editing[member.user_id]">{{groups[member.group]}}</td>
						<td v-if="!editing[member.user_id]">{{member.realname}}</td>
						<td v-if="!editing[member.user_id]">{{member.mobile}}</td>
						<td v-if="can_edit && editing[member.user_id]">
							<a v-on:click="canceledit(member.user_id)"><i class="fa fa-times" title="取消"></i></a>
							<a v-on:click="doedit(member.user_id)" class="green"><i class="fa fa-check" title="提交"></i></a>
						</td>
						<!-- username 不允许修改 -->
						<td v-if="editing[member.user_id]">{{member.username}}</td>
						<td v-if="editing[member.user_id]">
							<select class="mui-form-control" v-model="members[member.user_id].rev_group">
								<option v-if="member.group != $key" v-for="group in groups" value="{{$key}}">{{group}}</option>
								<option v-if="member.group == $key" v-for="group in groups" value="{{$key}}" selected>{{group}}</option>
							</select>
						</td>
						<td v-if="editing[member.user_id]">
							<input class="mui-form-control" type="text" v-model="members[member.user_id].rev_realname">
						</td>
						<td v-if="editing[member.user_id]">
							<input class="mui-form-control" type="tel" v-model="members[member.user_id].rev_mobile">
						</td>
					</tr>
				</tbody>
<? if (Group::is(D_MS)): ?>
				<tfoot>
					<tr>
						<td>
							<button type="button" class="mui-btn" data-mui-color="primary" v-on:click="adduser()">添加</button>
						</td>
						<td>
							<input class="mui-form-control" type="text" v-model="new_member.username" required>
						</td>
						<td>
							<select class="mui-form-control" v-model="new_member.group" required>
								<option v-for="group in groups" value="{{$key}}">{{group}}</option>
							</select>
						</td>
						<td>
							<input class="mui-form-control" type="text" v-model="new_member.realname" required>
						</td>
						<td>
							<input class="mui-form-control" type="tel" name="mobile" v-model="new_member.mobile" required>
						</td>
					</tr>
				</tfoot>
<? endif; ?>
			</table>
		</div>
	</div>
</div>
<script src="resources/js/page/member.js"></script>
