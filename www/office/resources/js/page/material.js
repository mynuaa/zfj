var materialVM = new Vue({
	el: '#content',
	data: {
		status_text: {
			'0': '<i class="fa fa-hourglass-half" title="请立即处理"></i>',
			'1': '<i class="fa fa-check" title="已批准该申请"></i>',
			'2': '<i class="fa fa-sign-out" title="物品已取走"></i>',
			'3': '<i class="fa fa-angellist" title="物品已归还"></i>',
			'-1': '<i class="fa fa-ban" title="已拒绝该申请"></i>',
			'-2': '<i class="fa fa-clock-o" title="请求已过期"></i>',
			'-3': '<i class="fa fa-warning" title="物品逾期未还，请联系负责人"></i>',
			'-4': '<i class="fa fa-compress" title="该请求与其它请求有冲突"></i>'
		},
		newmaterial: {
			name: '',
			can_borrow: false,
			count: 0,
			append: '',
			value: 0,
			rental: 0,
			deposit: 0,
			note: '',
			consumables: false
		},
		materials: {},
		editing: {},
		records: {},
		editrecord: {}
	},
	ready: function () {
		var scope = this;
		ajaxAction('?action=material', { _method: 'getlist' }, function (data) {
			var list = data.list;
			for (var i in list) {
				var material = list[i];
				material.consumables = (material.consumables == '1');
				material.can_borrow = (material.can_borrow == '1');
				Vue.set(scope.materials, material.id, material);
			}
		});
		ajaxAction('?action=material&_pn=1', { _method: 'getrecord' }, function (data) {
			var records = data.records.data;
			for (var i in records) {
				var record = records[i];
				record.order = Math.abs(record.status);
				Vue.set(scope.records, record.id, record);
			}
		});
	},
	methods: {
		getStatusText: function (status) {
			var scope = this;
			return scope.status_text[status] || '?';
		},
		getRecordClass: function (id) {
			var scope = this;
			var ret = ['status_' + scope.records[id].status];
			if (scope.editrecord[id]) {
				ret.push('tr-editing');
			}
			return ret.join(' ');
		},
		add: function () {
			var scope = this;
			var fields = ['name', 'count', 'append', 'value', 'rental', 'deposit', 'note', 'consumables', 'can_borrow'];
			var data = {
				_method: 'add'
			};
			for (var i in fields) {
				data[fields[i]] = scope.newmaterial[fields[i]];
				if (data[fields[i]] === '') {
					toast('请将表格填写完整。');
					return false;
				}
			}
			ajaxAction('?action=material', data, function (ret) {
				delete data._method;
				data.id = ret.id;
				Vue.set(scope.materials, ret.id, data);
			});
		},
		edit: function (id) {
			var scope = this;
			var material = scope.materials[id];
			var fields = ['name', 'count', 'append', 'value', 'rental', 'deposit', 'note', 'consumables', 'can_borrow'];
			for (var i in fields) {
				Vue.set(material, 'rev_' + fields[i], material[fields[i]]);
			}
			Vue.set(scope.editing, id, true);
		},
		doedit: function (id) {
			var scope = this;
			var material = scope.materials[id];
			var data = {
				_method: 'edit',
				id: id
			};
			var fields = ['name', 'count', 'append', 'value', 'rental', 'deposit', 'note', 'consumables', 'can_borrow'];
			for (var i in fields) {
				data[fields[i]] = material['rev_' + fields[i]];
			}
			ajaxAction('?action=material', data, function() {
				delete data._method;
				data.order = scope.materials[id].order;
				Vue.set(scope.materials, id, data);
				scope.canceledit(id);
			});
		},
		canceledit: function (id) {
			var scope = this;
			Vue.set(scope.editing, id, false);
		},
		del: function (id) {
			var scope = this;
			if (!confirm('确认要删除这条记录？')) return false;
			var data = {
				_method: 'delete',
				id: id
			};
			ajaxAction('?action=material', data, function (data) {
				Vue.delete(scope.materials, id);
			});
		},
		allow: function (id) {
			var scope = this;
			if (!confirm('确认要通过这条请求？')) return false;
			var data = {
				_method: 'alloworder',
				id: id
			};
			ajaxAction('?action=material', data, function (data) {
				var result = scope.records[id];
				Vue.set(result, 'handler', data.handler);
				Vue.set(result, 'status', '1');
				Vue.set(scope.records, id, result);
			});
		},
		reject: function (id) {
			var scope = this;
			if (!confirm('确认要拒绝这条请求？')) return false;
			var data = {
				_method: 'rejectorder',
				id: id
			};
			ajaxAction('?action=material', data, function (data) {
				var result = scope.records[id];
				Vue.set(result, 'handler', data.handler);
				Vue.set(result, 'status', '-1');
				Vue.set(scope.records, id, result);
			});
		},
		take: function (id) {
			var scope = this;
			Vue.set(scope.editrecord, id, true);
		},
		dotake: function (id) {
			var scope = this;
			var data = {
				_method: 'take',
				id: id,
				pawn: scope.records[id].rev_pawn,
				comment: scope.records[id].rev_comment || ''
			};
			if (!data.pawn || data.pawn == '') {
				toast('抵押物不能为空！');
				return false;
			}
			ajaxAction('?action=material', data, function (data) {
				var result = scope.records[id];
				Vue.set(result, 'handler', data.handler);
				Vue.set(result, 'pawn', result.rev_pawn);
				Vue.set(result, 'comment', result.rev_comment);
				Vue.set(result, 'status', '2');
				Vue.set(scope.records, id, result);
				scope.canceltake(id);
			});
		},
		canceltake: function (id) {
			var scope = this;
			Vue.set(scope.editrecord, id, false);
		},
		giveback: function (id) {
			var scope = this;
			if (!confirm('确定物品已归还？')) return;
			var data = {
				_method: 'giveback',
				id: id
			};
			ajaxAction('?action=material', data, function (data) {
				var result = scope.records[id];
				Vue.set(result, 'handler', data.handler);
				Vue.set(result, 'status', '3');
				Vue.set(scope.records, id, result);
			});
		}
	}
});
