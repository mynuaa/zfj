<?php

class ZfjAccessToken {
    
    
    /**
     * 生成access_token
     */
    private function creat_access_token($app_id, $app_secret){
        //产生随机40位字符串
        return $access_token;
    }
    
    /**
     * 验证$app_id, $app_secret是否是匹配的
     * 
     * @param unknown $app_id
     * @param unknown $app_secret
     */
    private function is_security($app_id, $app_secret){
        return true;
    }
    
    /**
     * 通过Db、File、Memcache、Redis保存数据
     */
    private function mem(){
        return true;
    }
    
    /**
     * 验证appid,token是否匹配，时间是否过期
     */
    private function verify_token(){
        return true;
    }
    /**
     * 对外提供的接口，通过此接口获取access_token，过期时间7200秒
     */
    public function get_access_token($app_id, $app_secret){
        //APP_ID是对应于南航青协的在纸飞机的一个第三方的应用的标识
        //APP_SECRET和上面那个结合起来验证APP_ID的有效性，通过一定的算法
        $flag = is_security($app_id, $app_secret);
        if($flag){
            //验证APP_ID，APP_SECRET成功，是青协的请求
            $access_token = $this->creat_access_token($app_id, $app_secret);
            $time = time(); //当前时间戳
            $data = array(
                'app_id' => $app_id,
                'token' => $access_token, 
                'time' => $time
            );
            mem($data); //通过Db、File、Memcache、Redis保存
            return json_encode(array('errcode'=>0, 'access_token'=>$access_token, 'expires_in'=>7200));
            //返回数据，expires_in是过期时间，7200秒
        }else{
            //验证APP_ID，APP_SECRET失败
            return json_encode(array('errcode'=>300x, 'errmsg'=>'验证APP_ID，APP_SECRET失败'));

        }
    }
    
    /**
     * 使用接口，已查询信息为例
     */
    public function search_info(){
        $xhmid = $_POST['xhmid'];
        $app_id = $_POST['app_id'];
        $access_token = $_POST['access_token'];
        $flag = verify_token($app_id, $access_token, time());//验证appid,token是否匹配，时间是否过期
        if($flag){
            $xhminfo = get_xhm_info($xhmid); //获取xhmid对于数据
            return json_encode($xhminfo);
        }else{
            return json_encode(array('errcode'=>300x, 'errmsg'=>$flag['errmag'])); //返回具体的错误
        }
    }
}