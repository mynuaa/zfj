# video

纸飞机视频区插件，使用 DPlayer。

注意在 DPlayer.min.js 中有一些修改的地方，以后若要升级请注意：

* 由于 DPlayer 的 API 里面有一项 id，与 discuz 的 id 参数冲突，因此将其改成了 player，并将 URL 中的 ? 改成了 &。

TODO: 添加用户头像的功能（数据已经封装到 API 中，就是每一条弹幕的 author）。