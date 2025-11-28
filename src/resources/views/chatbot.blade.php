@if( isset($chatbot) && $chatbot == 'SI' )
   <!-- <script type="text/javascript">
      var s=document.createElement("script");s.src="https://api.wcx.cloud/widget/?id=34c047e282bd4e30b353581f29484b97";
      document.head.appendChild(s);
   </script> -->
   <script type="text/javascript">var s=document.createElement("script");s.src="https://api.wcx.cloud/widget/?id=4591bc6a40274298864337974582b6a2";document.head.appendChild(s);</script>
   <button style="z-index: 3;" class="btn btn-primary p-0 border-0 rounded-circle  position-fixed bottom-0 end-0 mb-5 me-5" onclick="abrirChatbot()" value="hola">
   <img src="{{ asset('/mcr/img/chatbot.png') }}" alt="">
   </button>
@endif