<template>
  <div>
    <h3 class="page-title">Quốc gia</h3>
    <p class="text-muted mb-3">Mỗi quốc gia thuộc một châu lục. Phí ship lấy theo châu lục đó.</p>
    <div class="row">
      <div class="col-md-4 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <h4 class="card-title">{{ form.id ? "Sửa quốc gia" : "Thêm quốc gia" }}</h4>
            <div class="form-group">
              <label>Mã</label>
              <vs-input class="w-100" v-model="form.code" placeholder="VN" />
            </div>
            <div class="form-group">
              <label>Tên</label>
              <vs-input class="w-100" v-model="form.name" />
            </div>
            <div class="form-group">
              <label>Châu lục</label>
              <vs-select class="w-100" v-model="form.continent_id">
                <vs-select-item
                  v-for="item in continents"
                  :key="item.id"
                  :value="item.id"
                  :text="item.name"
                />
              </vs-select>
            </div>
            <vs-button color="primary" @click="save">Lưu</vs-button>
            <vs-button v-if="form.id" type="border" class="ml-2" @click="reset">Hủy</vs-button>
          </div>
        </div>
      </div>
      <div class="col-md-8 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <div class="form-group">
              <vs-select class="w-100" v-model="filter" placeholder="Lọc châu lục">
                <vs-select-item :value="0" text="Tất cả châu lục" />
                <vs-select-item
                  v-for="item in continents"
                  :key="'f-' + item.id"
                  :value="item.id"
                  :text="item.name"
                />
              </vs-select>
            </div>
            <vs-table max-items="20" pagination :data="filtered">
              <template slot="thead">
                <vs-th>Mã</vs-th>
                <vs-th>Tên</vs-th>
                <vs-th>Châu lục</vs-th>
                <vs-th>Hành động</vs-th>
              </template>
              <template slot-scope="{ data }">
                <vs-tr :key="row.id" v-for="row in data">
                  <vs-td>{{ row.code }}</vs-td>
                  <vs-td>{{ row.name }}</vs-td>
                  <vs-td>{{ row.continent }}</vs-td>
                  <vs-td>
                    <vs-button size="small" color="success" icon="edit" @click="edit(row)"></vs-button>
                    <vs-button size="small" color="danger" icon="delete_forever" @click="confirmDestroy(row)"></vs-button>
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
  name: "shippingCountries",
  data() {
    return {
      rows: [],
      continents: [],
      filter: 0,
      form: { id: 0, code: "", name: "", continent_id: 0 },
      pending: null,
    };
  },
  computed: {
    filtered() {
      if (!this.filter) return this.rows;
      return this.rows.filter((row) => Number(row.continent_id) === Number(this.filter));
    },
  },
  methods: {
    ...mapActions(["loadings"]),
    reset() {
      this.form = {
        id: 0,
        code: "",
        name: "",
        continent_id: this.continents.length ? this.continents[0].id : 0,
      };
    },
    edit(row) {
      this.form = {
        id: row.id,
        code: row.code,
        name: row.name,
        continent_id: row.continent_id,
      };
    },
    load() {
      this.loadings(true);
      Promise.all([
        HTTP.get("/api/website/shipping/continents"),
        HTTP.get("/api/website/shipping/countries"),
      ])
        .then(([continents, countries]) => {
          this.loadings(false);
          this.continents = (continents.data && continents.data.data) || [];
          this.rows = (countries.data && countries.data.data) || [];
          if (!this.form.id && !this.form.continent_id && this.continents.length) {
            this.form.continent_id = this.continents[0].id;
          }
        })
        .catch(() => {
          this.loadings(false);
          this.$error("Không tải được quốc gia");
        });
    },
    save() {
      this.loadings(true);
      HTTP.post("/api/website/shipping/countries", this.form)
        .then(() => {
          this.loadings(false);
          this.$success("Đã lưu quốc gia");
          this.reset();
          this.load();
        })
        .catch((error) => {
          this.loadings(false);
          const errors = error.response && error.response.data && error.response.data.errors;
          const first = errors ? Object.values(errors)[0] : null;
          const message = (first && first[0]) || (error.response && error.response.data && error.response.data.message);
          this.$error(message || "Lưu quốc gia thất bại");
        });
    },
    confirmDestroy(row) {
      this.pending = row;
      this.$vs.dialog({
        type: "confirm",
        color: "danger",
        title: "Xóa quốc gia",
        text: row.name,
        accept: this.destroy,
      });
    },
    destroy() {
      if (!this.pending) return;
      this.loadings(true);
      HTTP.post("/api/website/shipping/countries/delete/" + this.pending.id)
        .then(() => {
          this.loadings(false);
          this.$success("Đã xóa quốc gia");
          this.pending = null;
          this.load();
        })
        .catch(() => {
          this.loadings(false);
          this.$error("Xóa quốc gia thất bại");
        });
    },
  },
  mounted() {
    this.load();
  },
};
</script>
