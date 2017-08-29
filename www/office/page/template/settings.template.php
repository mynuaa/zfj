<script>
var curVersion=<?=$curver?>, selver=<?=$version?>, pwurl="<?=$pwurl?>";
</script>
<div id="content">
	<h3>设置中心</h3>
	<div class="scrollable">
		<table>
			<thead>
				<th width="20%">属性</th>
				<th>值</th>
				<th width="20%">操作</th>
			</thead>
			<tbody>
				<? if (Group::is(D_XX)): ?>
				<tr>
					<td>微信欢迎语</td>
					<td>
						<div class="mui-form-group">
							<form id="wechat_welcome_text" action="?action=wechat_welcome_text" method="post">
								<textarea rows="4" class="mui-form-control" name="text"><?=$wechat_welcome_text?></textarea>
							</form>
						</div>
					</td>
					<td><button class="mui-btn" data-mui-color="primary" onclick="javascript:document.getElementById('wechat_welcome_text').submit()">修改</button></td>
				</tr>
				<tr>
					<td>微信帮助文字</td>
					<td>
						<div class="mui-form-group">
							<form id="wechat_help_text" action="?action=wechat_help_text" method="post">
								<textarea rows="4" class="mui-form-control" name="text"><?=$wechat_help_text?></textarea>
							</form>
						</div>
					</td>
					<td><button class="mui-btn" data-mui-color="primary" onclick="javascript:document.getElementById('wechat_help_text').submit()">修改</button></td>
				</tr>
				<? endif; ?>
				<? if (Group::is(D_MS | D_FW | P_FB | P_BZ | P_GW)): ?>
				<tr>
					<td>预约维修状态</td>
					<td><span>当前为【<?=$repair_status?>】状态。</span></td>
					<td><button class="mui-btn" data-mui-color="primary" onclick="javascript:window.location='?action=record&type=switch_status'">切换</button></td>
				</tr>
				<? endif; ?>
				<? if (Group::is(D_JS | D_XX | P_FB | P_BZ | P_GW)): ?>
				<tr>
					<td>自动回复</td>
					<td><span>当前为【<?=$auto_reply?>】状态。</span></td>
					<td><button class="mui-btn" data-mui-color="primary" onclick="javascript:window.location='?action=settings&type=switch_auto_reply_status'">切换</button></td>
				</tr>
				<? endif; ?>
				<? if (Group::is(D_JS)): ?>
				<tr>
					<td>当前 Access Token</td>
					<td><input type="text" class="mui-form-control" id="access_token" value="<?=$access_token?>"></td>
					<td><button class="mui-btn" data-mui-color="accent" onclick="javascript:document.getElementById('access_token').select()">全选</button></td>
				</tr>
				<? endif; ?>
			</tbody>
		</table>
	</div>
	<? if (Group::is(D_JS)): ?>
	<h3>飞机墙参数</h3>
	<div class="scrollable">
		<table>
			<thead>
				<tr>
					<th colspan="3">
						<style>
							#pwver{width:auto;display:inline;}
						</style>
						<select id="pwver" class="mui-form-control" onchange="selChange(this.value)"><?
							$data = null;
							foreach ($pw_history as $row) {
								echo "<option value=\"${row['pw_id']}\"";
								if ($row['pw_id'] == $version) {
									echo ' selected="selected">';
									$data = $row;
								}
								else echo '>';
								echo "${row['pw_title']}";
								if ($row['pw_id'] == $curver) echo '（当前版本）';
								echo '</option>';
							}
							if (!$data) echo '<option selected="selected">错误的编号</option>';
						?>
						</select>
						<? if ($data): ?>
						<button class="mui-btn" data-mui-color="primary" id="useThis" onclick="use()" <?=(($data['pw_id'] == $curver) ? 'disabled>这是当前版本' : '>使用此版本')?></button>
						<button class="mui-btn" data-mui-color="primary" id="saveSetting" disabled="disabled" onclick="save()">无需保存</button>
						<button class="mui-btn" data-mui-color="primary" id="preview" onclick="prev()">预览</button>
						<? else: ?>
						<button class="mui-btn" data-mui-color="primary" disabled>……</button>
						<? endif; ?>
					</th>
				</tr>
				<tr>
					<th>选项</th>
					<th>值</th>
					<th>说明</th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td width="20%"><b>飞机墙主题</b></td>
					<td width="40%">
						<div class="mui-form-group">
							<input type="text" id="pw_title" class="mui-form-control" value="<?=htmlentities($data['pw_title'])?>" onchange="modify()">
						</div>
					</td>
					<td width="40%"><span>将显示在页面标题栏。</span></td>
				</tr>
			</tbody>
			<tfoot>
				<tr>
					<td>添加一个飞机墙</td>
					<td><input type="text" id="newpw" class="mui-form-control" placeholder="飞机墙主题" required></td>
					<td><button type="submit" class="mui-btn" data-mui-color="primary" onclick="newPW()">添加</button></td>
				</tr>
			</tfoot>
		</table>
	</div>
	<h3>晚会节目单</h3>
	<div class="scrollable">
		<form action="?action=show_list" method="post">
			<table>
				<thead>
					<tr>
						<td>选项</td>
						<td>值</td>
						<td>说明</td>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td>是否启用</td>
						<td>
							<div class="mui-form-group">
								<div class="mui-radio">
									<label><input type="radio" name="enable_show_list" value="1"<?=($enable_show_list == '1' ? 'checked="checked"' : '')?>>启用</label>
								</div>
								<div class="mui-radio">
									<label><input type="radio" name="enable_show_list" value="0"<?=($enable_show_list == '0' ? 'checked="checked"' : '')?>>禁用</label>
								</div>
							</div>
						</td>
						<td>只有启用之后才可以打开节目单页面。</td>
					</tr>
					<tr>
						<td>节目单</td>
						<td>
							<div class="mui-form-group">
								<textarea name="show_list" class="mui-form-control" rows="15" style="line-height:1.2em"><?=$show_list?></textarea>
							</div>
						</td>
						<td>
							<pre style="text-align:left;font-size:0.8em;font-family:Consolas,'微软雅黑';line-height:1.2em">格式如下：
	{
	    "list": [
	        {
	            "id": 节目1ID,
	            "name": 节目1名称,
	            "actors": 节目1演员,
	            "bg_url": 节目1PPT背景图片
	        }, {
	            "id": 节目2ID,
	            "name": 节目2名称,
	            "actors": 节目2演员,
	            "bg_url": 节目2PPT背景图片
	        }, {
	            ....
	        }
	    ]
	}</pre>
						</td>
					</tr>
					<tr>
						<td>当前节目ID</td>
						<td>
							<div class="mui-form-group">
								<input type="number" class="mui-form-control" min="0" name="current_show" value="<?=$current_show?>">
							</div>
						</td>
						<td>与左边的ID相对应。</td>
					</tr>
				</tbody>
				<tfoot>
					<tr>
						<td colspan="3">
							<button type="submit" class="mui-btn" data-mui-color="primary">保存设置</button>
						</td>
					</tr>
				</tfoot>
			</table>
		</form>
	</div>
	<h3>Webhook 记录</h3>
	<div class="scrollable">
		<style>
			pre{line-height:1em;}
			.oneline>pre{height:1em;overflow:hidden;}
			.cmd-output{cursor:pointer;}
			.cmd-output:hover{background:rgba(0,0,0,0.1);}
		</style>
		<table>
			<thead>
				<tr>
					<td>项目名称</td>
					<td>触发者</td>
					<td>最后提交者</td>
					<td>最后提交者邮箱</td>
					<td>提交信息</td>
					<td>状态</td>
					<td>触发时间</td>
					<td>命令行输出</td>
				</tr>
			</thead>
			<tbody>
				<tr v-for="wlog in webhookLogs" v-bind:key="wlog.log_id">
					<td>{{wlog.project_name}}</td>
					<td>{{wlog.trigger_user}}</td>
					<td>{{wlog.commit_user}}</td>
					<td>{{wlog.commit_user_email}}</td>
					<td>{{wlog.commit_message}}</td>
					<td v-html="wlog.status"></td>
					<td>{{wlog.log_time}}</td>
					<td><button class="mui-btn" data-mui-color="primary" v-on:click="show(wlog)">详情</button></td>
				</tr>
			</tbody>
		</table>
	</div>
	<c-popup
		v-if="consoleOutput !== null"
		title="命令行输出"
		v-bind:content="consoleOutput"
		v-bind:close="close">
	</c-popup>
	<? endif; ?>
</div>
<script src="resources/js/page/settings.js"></script>
