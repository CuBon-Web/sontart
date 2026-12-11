<template>
  <div>
      <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
          <div class="card">
            <div class="card-body">
              <h4 class="card-title">Danh sách danh mục cấp 3</h4>
              <vs-button
                type="gradient"
                style="float:right;"
                :disabled="!$hasPermission('product.create')"
                @click="$goIfAllowed('product.create', { name: 'add_type_three' }, 'Bạn không có quyền thêm mới danh mục cấp 3.')"
              >Thêm mới</vs-button>
              <vs-input
                icon="search"
                placeholder="Search"
                v-model="keyword"
                @keyup="searchCategory()"
              />
              <vs-table max-items="20" pagination :data="list">
                <template slot="thead">
                  <vs-th>ID</vs-th>
                  <vs-th>Tên</vs-th>
                  <vs-th>Danh mục chính</vs-th>
                  <vs-th>Danh mục cấp 1</vs-th>
                  <vs-th>Danh mục cấp 2</vs-th>
                  <vs-th>Hành động</vs-th>
                </template>
                <template slot-scope="{data}">
                  <vs-tr :key="indextr" v-for="(tr, indextr) in data">
                    <vs-td :data="tr.id">{{tr.id}}</vs-td>
                    <vs-td :data="tr.name">{{ langLabel(tr.name) }}</vs-td>
                    <vs-td>{{ tr.cate ? langLabel(tr.cate) : '--Trống--' }}</vs-td>
                    <vs-td>{{ tr.type ? langLabel(tr.type) : '--Trống--' }}</vs-td>
                    <vs-td>{{ tr.type_two ? langLabel(tr.type_two) : '--Trống--' }}</vs-td>
                    <vs-td :data="tr.id">
                      <router-link :to="{name:'edit_type_three',params:{id:tr.id}}">
                        <vs-button
                          vs-type="gradient"
                          size="lagre"
                          color="success"
                          icon="edit"
                        ></vs-button>
                      </router-link>
                      <vs-button vs-type="gradient" size="lagre" color="red" icon="delete_forever" @click="confirmDestroy(tr.id)"></vs-button>
                    </vs-td>
                  </vs-tr>
                </template>
              </vs-table>
            </div>
          </div>
        </div>
      </div>
  </div>
</template>

<script>
import { mapActions } from "vuex";
import langFields from "../../core/mixins/langFields";
export default {
  mixins: [langFields],
  data: () => ({
    keyword: null,
    list: [],
    timer:0,
    id_item :''
  }),
  methods: {
    ...mapActions(["listTypeThree","destroyTypeThree", "loadings"]),
    listTypeThrees() {
      this.loadings(true);
      this.listTypeThree({ keyword: this.keyword })
      .then(response => {
          this.loadings(false);
          this.list = response.data;
        });
    },
    searchCategory() {
      if (this.timer) {
        clearTimeout(this.timer);
        this.timer = null;
      }
      this.timer = setTimeout(() => {
          this.listTypeThree({ keyword: this.keyword })
          .then(response => {
            this.list = response.data;
          });
      }, 800);
    },
    destroy(){
      this.loadings(true);
      this.destroyTypeThree(this.id_item)
      .then(response => {
        this.listTypeThrees()
        this.loadings(false);
        this.$success('Xóa danh mục thành công');
      });
    },
    confirmDestroy(id){
      this.id_item = id;
      this.$vs.dialog({
        type:'confirm',
        color: 'danger',
        title: `Bạn có chắc chắn`,
        text: 'Xóa danh mục này',
        accept:this.destroy
      })
    }
  },
  mounted() {
    this.listTypeThrees()
  }
};
</script>
<style>
</style>
