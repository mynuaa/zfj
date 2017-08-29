var repairVM = new Vue({
	el: '#content',
	data: {
		repairStatus: 0,
		records: {},
		processing: {},
		members: [],
		prepareRepair: {
			status: false,
			record_id: 0,
			fwb_name: ''
		},
		prepareFinish: {
			status: false,
			record_id: 0,
			method: ''
		},
		newRecord: {
			stu_num: '',
			user_mobile: '',
			email: '',
			oem: '',
			prob: ''
		},
		loading: true
	},
	ready: function () {
		var scope = this;
		scope.updateInfo();
		scope.loadProcessList();
		scope.getMembers();
	},
	methods: {
		updateInfo: function (status) {
			var scope = this;
			if (!status) {
				status = 0;
			}
			var data = {
				_method: 'getlist',
				status: status,
				repairStatus: scope.repairStatus
			};
			ajaxAction('?action=repair', data, function (data) {
				if (data.repairStatus)  {
					scope.repairStatus = data.repairStatus;
					var list = data.list;
					for (var i in list) {
						var record = list[i];
						Vue.set(scope.records, record.record_id, record);
					}
					scope.loading = false;
				}
			});
			// 只有未处理的记录才需要轮询
			if (status == 0) {
				setTimeout(scope.updateInfo, 5000);
			}
		},
		loadProcessList: function () {
			var scope = this;
			var data = {
				_method: 'getlist',
				status: 1
			};
			ajaxAction('?action=repair', data, function (data) {
				if (!data.repairStatus) return;
				scope.repairStatus = data.repairStatus;
				var list = data.list;
				for (var i in list) {
					var record = list[i];
					Vue.set(scope.processing, record.record_id, record);
				}
				scope.loading = false;
			});
		},
		getMembers: function () {
			var scope = this;
			ajaxAction('?action=repair', { _method: 'getmembers' }, function (data) {
				scope.members = data.members;
				scope.prepareRepair.fwb_name = data.members[0];
			});
		},
		newrecord: function () {
			var scope = this;
			var fields = ['stu_num', 'user_mobile', 'email', 'oem', 'prob'];
			var data = { _method: 'newrecord' };
			for (var i in fields) {
				var field = fields[i];
				if (scope.newRecord[field] == '') {
					toast('请将表格填写完整。');
					return false;
				}
				data[field] = scope.newRecord[field];
			}
			for (var i in fields) {
				var field = fields[i];
				scope.newRecord[field] = '';
			}
			ajaxAction('?action=repair', data, function (ret) {
				delete data._method;
				data.record_id = ret.record_id;
				data.add_time = ret.add_time;
				Vue.set(scope.records, ret.record_id, data);
			});
		},
		start: function (id) {
			var scope = this;
			scope.prepareRepair.status = true;
			scope.prepareRepair.record_id = id;
		},
		dostart: function () {
			var scope = this;
			var data = {
				_method: 'start',
				record_id: scope.prepareRepair.record_id,
				fwb_name: scope.prepareRepair.fwb_name
			};
			ajaxAction('?action=repair', data, function (data) {
				var id = scope.prepareRepair.record_id;
				var record = scope.records[id];
				record.fwb_name = scope.prepareRepair.fwb_name;
				record.start_time = data.start_time;
				Vue.set(scope.records, id, record);
				Vue.set(scope.processing, id, scope.records[id]);
				Vue.delete(scope.records, id);
				scope.cancelstart();
			});
		},
		cancelstart: function () {
			var scope = this;
			scope.prepareRepair.status = false;
			scope.prepareRepair.record_id = 0;
		},
		refuse: function (id) {
			var scope = this;
			if (!confirm('原则上只有无意义的请求才可以拒绝，确定要拒绝这个请求？')) return false;
			var data = {
				_method: 'refuse',
				id: id
			};
			ajaxAction('?action=repair', data, function (data) {
				Vue.delete(scope.records, id);
			});
		},
		finish: function (id) {
			var scope = this;
			scope.prepareFinish.status = true;
			scope.prepareFinish.record_id = id;
			scope.prepareFinish.method = '';
		},
		dofinish: function () {
			var scope = this;
			if (scope.checkValidate()) {
				var data = {
					_method: 'finish',
					record_id: scope.prepareFinish.record_id,
					method: scope.prepareFinish.method
				};
				ajaxAction('?action=repair', data, function (data) {
					Vue.delete(scope.processing, scope.prepareFinish.record_id);
					// TODO: replace `reload` to ajax
					location.reload();
				});
			}
		},
		cancelfinish: function () {
			var scope = this;
			scope.prepareFinish.status = false;
			scope.prepareFinish.record_id = 0;
		},
		giveup: function (id) {
			var scope = this;
			if (!confirm('放弃记录不可撤销，请确认。')) return false;
			var data = {
				_method: 'giveup',
				id: id
			};
			ajaxAction('?action=repair', data, function (data) {
				Vue.delete(scope.processing, id);
			});
		},
		checkValidate: function () {
			var scope = this;
			var s = scope.prepareFinish.method;
			s = s.replace(/[\~\!\@\#\$\%\^\&\*\(\)\_\+\s\,\.]+/g, '');
			if (s == '') {
				toast('请认真填写维修方法，谢谢。');
				return false;
			} else {
				return true;
			}
		}
	}
});