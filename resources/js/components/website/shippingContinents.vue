<template>
  <div>
    <h3 class="page-title">Châu lục</h3>
    <p class="text-muted mb-3">
      Phí vận chuyển tính theo châu lục. Việt Nam là một mức riêng.
      Mức “chưa xác định” dùng khi khách chưa chọn quốc gia và không xóa được.
    </p>
    <div class="row">
      <div class="col-md-4 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <h4 class="card-title">{{ form.id ? "Sửa châu lục" : "Thêm châu lục" }}</h4>
            <div class="form-group">
              <label>Tên</label>
              <vs-input class="w-100" v-model="form.name" />
            </div>
            <div class="form-group">
              <label>Phí vận chuyển (₫)</label>
              <vs-input type="number" class="w-100" v-model="form.fee" />
            </div>
            <vs-button color="primary" @click="save">Lưu</vs-button>
            <vs-button v-if="form.id" type="border" class="ml-2" @click="reset">Hủy</vs-button>
          </div>
        </div>
      </div>
      <div class="col-md-8 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <vs-table max-items="20" pagination :data="rows">
              <template slot="thead">
                <vs-th>Tên</vs-th>
                <vs-th>Phí</vs-th>
                <vs-th>Quốc gia</vs-th>
                <vs-th>Hành động</vs-th>
              </template>
              <template slot-scope="{ data }">
                <vs-tr :key="row.id" v-for="row in data">
                  <vs-td>{{ row.name }}</vs-td>
                  <vs-td>{{ Number(row.fee).toLocaleString("vi-VN") }}₫</vs-td>
                  <vs-td>{{ row.countries_count }}</vs-td>
                  <vs-td>
                    <vs-button size="small" color="success" icon="edit" @click="edit(row)"></vs-button>
                    <vs-button
                      v-if="!row.is_fallback"
                      size="small"
                      color="danger"
                      icon="delete_forever"
                      @click="confirmDestroy(row)"
                    ></vs-button>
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
import { HTTP } from "../../core/plugins/http";
import { mapActions } from "vuex";

export default {
  name: "shippingContinents",
  data() {
    return {
      rows: [],
      form: { id: 0, name: "", fee: 0 },
      pending: null,
    };
  },
  methods: {
    ...mapActions(["loadings"]),
    reset() {
      this.form = { id: 0, name: "", fee: 0 };
    },
    edit(row) {
      this.form = { id: row.id, name: row.name, fee: row.fee };
    },
    load() {
      this.loadings(true);
      HTTP.get("/api/website/shipping/continents")
        .then((response) => {
          this.loadings(false);
          this.rows = (response.data && response.data.data) || [];
        })
        .catch(() => {
          this.loadings(false);
          this.$error("Không tải được châu lục");
        });
    },
    save() {
      this.loadings(true);
      HTTP.post("/api/website/shipping/continents", this.form)
        .then(() => {
          this.loadings(false);
          this.$success("Đã lưu châu lục");
          this.reset();
          this.load();
        })
        .catch((error) => {
          this.loadings(false);
          const message = error.response && error.response.data && error.response.data.message;
          this.$error(message || "Lưu châu lục thất bại");
        });
    },
    confirmDestroy(row) {
      this.pending = row;
      this.$vs.dialog({
        type: "confirm",
        color: "danger",
        title: "Xóa châu lục",
        text: row.name,
        accept: this.destroy,
      });
    },
    destroy() {
      if (!this.pending) return;
      this.loadings(true);
      HTTP.post("/api/website/shipping/continents/delete/" + this.pending.id)
        .then(() => {
          this.loadings(false);
          this.$success("Đã xóa châu lục");
          this.pending = null;
          this.load();
        })
        .catch((error) => {
          this.loadings(false);
          const message = error.response && error.response.data && error.response.data.message;
          this.$error(message || "Xóa châu lục thất bại");
        });
    },
  },
  mounted() {
    this.load();
  },
};
</script>
