<template>
  <div>
    <h3 class="page-title">Phí vận chuyển</h3>
    <p class="text-muted mb-3">
      Khách chọn quốc gia lúc thanh toán. Hệ thống lấy mức phí của châu lục tương ứng.
      Việt Nam có mức riêng. Mức “Chưa xác định” dùng khi khách chưa chọn quốc gia.
      Nhập 0 nếu vùng đó miễn phí vận chuyển.
    </p>
    <div class="row">
      <div class="col-md-8 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <div class="form-group" v-for="row in rows" :key="row.zone">
              <label>{{ row.label }} (₫)</label>
              <vs-input type="number" class="w-100" v-model="row.fee" />
            </div>
            <vs-button color="primary" @click="save">Lưu phí vận chuyển</vs-button>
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
  name: "shippingRate",
  data() {
    return { rows: [] };
  },
  methods: {
    ...mapActions(["loadings"]),
    load() {
      this.loadings(true);
      HTTP.get("/api/website/shipping-rates")
        .then((response) => {
          this.loadings(false);
          this.rows = (response.data && response.data.data) || [];
        })
        .catch(() => {
          this.loadings(false);
          this.$error("Không tải được phí vận chuyển");
        });
    },
    save() {
      this.loadings(true);
      HTTP.post("/api/website/shipping-rates", { rates: this.rows })
        .then((response) => {
          this.loadings(false);
          this.rows = (response.data && response.data.data) || this.rows;
          this.$success("Đã lưu phí vận chuyển");
        })
        .catch(() => {
          this.loadings(false);
          this.$error("Lưu phí vận chuyển thất bại");
        });
    },
  },
  mounted() {
    this.load();
  },
};
</script>
