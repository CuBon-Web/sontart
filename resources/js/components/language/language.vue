<template>
  <div class="lang-page">
    <div class="card">
      <div class="card-body">
        <div class="lang-head">
          <div>
            <h4 class="card-title">Ngôn ngữ</h4>
            <p class="card-description">Thêm mới hoặc sửa ngôn ngữ</p>
          </div>
          <vs-button type="gradient" @click="popupActivo=true">Thêm ngôn ngữ</vs-button>
        </div>
        <vs-input class="lang-search" icon="search" placeholder="Tìm theo tên" v-model="objData.name" @keyup="searchLanguage()" />
        <div class="lang-table">
          <vs-table stripe :data="list" max-items="10" pagination>
            <template slot="thead">
              <vs-th>Mã ngôn ngữ</vs-th>
              <vs-th>Tên</vs-th>
              <vs-th>Thứ tự hiển thị</vs-th>
              <vs-th>Thao tác</vs-th>
            </template>
            <template slot-scope="{data}">
              <vs-tr :key="indextr" v-for="(tr, indextr) in data">
                <vs-td>{{tr.code}}</vs-td>
                <vs-td>{{tr.name}}</vs-td>
                <vs-td>{{tr.priority}}</vs-td>
                <vs-td>
                  <div class="lang-actions">
                    <vs-button size="small" color="success" icon="edit" @click="editLang(tr.code)"></vs-button>
                    <vs-button size="small" color="danger" icon="delete_forever" @click="confirmDestroy(tr.code)"></vs-button>
                  </div>
                </vs-td>
              </vs-tr>
            </template>
          </vs-table>
        </div>
      </div>
    </div>
    <vs-popup class="lang-popup" title="Thêm mới ngôn ngữ" :active.sync="popupActivo">
      <AddLanguage @closePopup="closePop($event)" />
    </vs-popup>
    <vs-popup class="lang-popup" title="Sửa ngôn ngữ" :active.sync="popupEdit">
      <EditLanguage @closePopupEdit="closePopEdit($event)" :item="detailLang" />
    </vs-popup>
  </div>
</template>


<script>
import Swal from "sweetalert2";
import { mapActions } from "vuex";
import AddLanguage from "../layouts/modal/language/language";
import EditLanguage from "../layouts/modal/language/language_edit";
export default {
  data() {
    return {
      list: [],
      keyword: "",
      id_item: "",
      popupActivo: false,
      popupEdit:false,
      objData:{
        name:"",
        status:"",
        pageIndex:"",
        pageSize:"",
        keyword: "",
      },
      detailLang:{}
    };
  },
  components: { AddLanguage, EditLanguage },
  computed: {},
  watch: {},
  methods: {
    ...mapActions(["listLanguage","detailLanguage","destroyLanguage", "loadings"]),
    closePop(event) {
      this.listLanguages();
      this.popupActivo = event;
    },
    closePopEdit(event){
      this.listLanguages();
      this.popupEdit = event;
    },
    editLang(id){
      this.popupEdit=true
      this.detailLanguage({code:id}).then(response => {
        this.detailLang = response.data;
      })
      .catch(err => {
          this.detailLang = err.data;
        });
    },
    searchLanguage() {
      if (this.timer) {
        clearTimeout(this.timer);
        this.timer = null;
      }
      this.timer = setTimeout(() => {
          this.listLanguage(this.objData)
          .then(response => {
            this.list = response.data;
          });
      }, 800);
    },
    listLanguages() {
      this.loadings(true);
      this.listLanguage(this.objData)
        .then(response => {
          this.loadings(false);
          this.list = response.data;
        })
        .catch(err => {
          this.loadings(false);
          this.list = err.data;
        });
    },
    destroy(){
      this.loadings(true);
      this.destroyLanguage(this.id_item)
      .then(response => {
        this.listLanguages();
        this.loadings(false);
        this.$success('Xóa ngôn ngữ thành công');
      });
    },
    confirmDestroy(code){
      this.id_item = code;
      this.$vs.dialog({
        type:'confirm',
        color: 'danger',
        title: `Bạn có chắc chắn`,
        text: 'Xóa ngôn ngữ này',
        accept:this.destroy
      })
    }
  },
  mounted() {
    this.listLanguages();
  }
};
</script>

<style scoped>
.lang-page {
  width: 100%;
  max-width: 100%;
}
.lang-head {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 16px;
  margin-bottom: 14px;
}
.lang-head .card-title,
.lang-head .card-description {
  margin-bottom: 0;
}
.lang-search {
  display: block;
  max-width: 320px;
  margin-bottom: 12px;
}
.lang-table {
  width: 100%;
  overflow-x: auto;
}
.lang-actions {
  display: flex;
  align-items: center;
  gap: 6px;
}
@media (max-width: 640px) {
  .lang-head {
    flex-direction: column;
    align-items: stretch;
  }
  .lang-search {
    max-width: none;
  }
}
</style>

<style>
.lang-popup .vs-popup {
  width: 520px;
  max-width: calc(100vw - 32px);
}
.lang-popup .vs-popup--content {
  padding: 8px 16px 16px;
}
.lang-popup .card-body {
  padding: 0;
}
</style>