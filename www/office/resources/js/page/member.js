var memberVM = new Vue({
	el: '#members',
	data: {
		members: {},
		groups: {},
		can_edit: false,
		editing: {},
		new_member: {
			username: '',
			group: 1,
			realname: '',
			mobile: ''
		},
		loading: true
	},
	ready: function () {
		var scope = this;
		ajaxAction('?action=member', { method: 'getlist' }, function (data) {
			for (var i in data.department) {
				var dep = data.department[i];
				for (var j in data.position) {
					var pos = data.position[j];
					Vue.set(scope.groups, i | j, dep + pos);
				}
			}
			Vue.set(scope.groups, 1, '系统管理员');
			var list = data.member;
			for (var i in list) {
				var member = list[i];
				Vue.set(scope.members, member.user_id, member);
			}
			scope.can_edit = data.can_edit;
			scope.loading = false;
		});
	},
	methods: {
		adduser: function () {
			var scope = this;
			var data = {
				method: 'add',
				username: scope.new_member.username,
				group: scope.new_member.group,
				realname: scope.new_member.realname,
				mobile: scope.new_member.mobile
			};
			ajaxAction('?action=member', data, function (data) {
				var member_to_add = {
					user_id: data.id,
					username: scope.new_member.username,
					group: scope.new_member.group,
					realname: scope.new_member.realname,
					mobile: scope.new_member.mobile
				};
				Vue.set(scope.members, data.id, member_to_add);
			});
			return false;
		},
		edituser: function (id) {
			var scope = this;
			var member = scope.members[id];
			var fields = ['group', 'realname', 'mobile'];
			for (var i in fields) {
				Vue.set(member, 'rev_' + fields[i], member[fields[i]]);
			}
			Vue.set(scope.editing, id, true);
		},
		doedit: function (id) {
			var scope = this;
			var member = scope.members[id];
			var data = {
				method: 'edit',
				id: id,
				group: member.rev_group,
				realname: member.rev_realname,
				mobile: member.rev_mobile
			};
			ajaxAction('?action=member', data, function (data) {
				Vue.set(scope.editing, id, false);
				var fields = ['group', 'realname', 'mobile'];
				for (var i in fields) {
					member[fields[i]] = member['rev_' + fields[i]];
				}
				Vue.set(scope.members, id, member);
			});
		},
		canceledit: function (id) {
			var scope = this;
			Vue.set(scope.editing, id, false);
		},
		deluser: function (id) {
			var scope = this;
			if (!confirm('确定将 ' + scope.members[id].realname + ' 移出团队？')) return false;
			var data = {
				method: 'delete',
				id: id
			};
			ajaxAction('?action=member', data, function (data) {
				Vue.delete(scope.members, id);
			});
		}
	}
});
