<template>
  <div class="row"  style=" width: 873px; ">
    <div class="col-md-2 myUser">
        <ul class="user">
           <strong>Chat List</strong>
           <hr>
        <li v-for="(user, index) in users" :key="index" >
          <a href="" @click.prevent="userMessage(user.id)" >

            <img v-if="user.role === 'user' " :src="'/upload/user_image/'+user.photo"
              alt="UserImage"
              class="userImg"
            />

             <img v-else :src="'/upload/agent_image/'+user.photo"
              alt="UserImage"
              class="userImg"
            />


            <span class="text-center username">{{ user.name }}</span>
          </a>
        </li>

      </ul>
    </div>
    <div class="col-md-10" v-if="allmessages.user" >
      <div class="card">
        <div class="text-center card-header myrow">
          <strong> Selected {{ allmessages.user.name }} </strong>
        </div>
        <div class="card-body chat-msg">
          <ul class="chat" v-for="(msg,index) in allmessages.messages" :key="index" >

           <li class="clearfix sender" v-if="allmessages.user.id === msg.sender_id" >
              <span class="clearfix mx-2 chat-img left">
              <img :src="'/upload/agent_image/'+msg.user.photo"
                  class="userImg"
                  alt="userImg"
                />
              </span>
              <div class="clearfix chat-body2">
                <div class="clearfix header">
                  <strong class="primary-font">{{ msg.user.name }}</strong>
                  <small class="right text-muted">
                  {{ dateTime(msg.created_at) }}
                  </small>
                  <!-- //if send with product id  -->
                </div>

                <p>{{ msg.msg }}</p>
              </div>
            </li>

        <!-- my part  -->
            <li class="clearfix buyer" v-else>
              <span class="clearfix mx-2 chat-img right">
                <img :src="'/upload/user_image/'+msg.user.photo"
                  class="userImg"
                  alt="userImg"
                />
                 </span>
              <div class="clearfix chat-body">
                <div class="clearfix header">
                  <small class="left text-muted"
                    >{{ dateTime(msg.created_at) }}</small>
               <strong class="right primary-font">{{ msg.user.name }} </strong>
                </div>
                <p>{{ msg.msg }}</p>
              </div>
            </li>

            <li class="clearfix sender">
              <span class="clearfix mx-2 chat-img left"> </span>
            </li>

          </ul>
        </div>
        <div class="card-footer">
          <div class="input-group">
            <input
              id="btn-input"
              type="text"
              v-model="msg"
              class="form-control input-sm"
              placeholder="Type your message here..."
            />
            <span class="input-group-btn">
              <button class="btn btn-primary" @click.prevent="sendMsg()" >Send</button>
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import moment from 'moment';
export default {
	data(){
		return {
			users: {},
			allmessages: {},
			selectedUser: '',
			msg:'',
			moment: moment,

		}
	},

	created(){
		this.getAllUser();

		setInterval(() => {
			this.userMessage(this.selectedUser);
		},1000);
	},

	methods:{

		getAllUser(){
			axios.get('/user-all')
			.then((res) => {
				this.users = res.data;
			}).catch((err) => {

			});
		},

		userMessage(userId){
			axios.get('/user-message/'+userId)
			.then((res) => {
				this.allmessages = res.data;
				this.selectedUser = userId;
			}).catch((err) => {

			});
		},

		sendMsg(){
			axios.post('/send-message',{ receiver_id:this.selectedUser,msg:this.msg })
			.then((res) => {
				this.msg = "";
				this.userMessage(this.selectedUser);
				console.log(res.data);
			}).catch((err) => {
				this.errors = err.response.data.errors;
			})
		},
		dateTime(value){
			return moment().format("MMM Do YY");
		}

	},

};
</script>




<style>

.username {
  color: #000;
}

.myrow{
    background: #F3F3F3;
    padding: 25px;
}

.myUser{
     padding-top: 30px;
     overflow-y: scroll;
    height: 450px;
    background: #F2F6FA;
}
.user li {
  list-style: none;
  margin-top: 20px;

}

.user li a:hover {
  text-decoration: none;
  color: red;
}
.userImg {
  height: 30px;
    width: 30px;
  border-radius: 20%;
}
.chat {
  list-style: none;
  margin: 0;
  padding: 0;
}

.chat li {
  margin-bottom: 40px;
  padding-bottom: 5px;
  margin-top: 20px;
  width: 80%;
  height: 10px;
}

.chat li .chat-body p {
  margin: 0;
}

.chat-msg {
  overflow-y: scroll;
  height: 350px;
  background: #F2F6FA;
}
.chat-msg .chat-img {
  width: 100px;
  height: 100px;
}
.chat-msg .img-circle {
  border-radius: 50%;
}
.chat-msg .chat-img {
  display: inline-block;
}
.chat-msg .chat-body {
  display: inline-block;
  max-width: 45%;
  margin-right: -73px;
  background-color: #891631;
  border-radius: 12.5px;
  padding: 15px;
}
.chat-msg .chat-body2 {
  display: inline-block;
  max-width: 80%;
  margin-left: -64px;
  background-color: #080000;
  border-radius: 12.5px;
  padding: 15px;
}
.chat-msg .chat-body strong {
  color: #0169da;
}

.chat-msg .buyer {
  text-align: right;
  float: right;
}
.chat-msg .buyer p {
  text-align: left;
}
.chat-msg .sender {
  text-align: left;
  float: left;
}
.chat-msg .left {
  float: left;
}
.chat-msg .right {
  float: right;
}

</style>
