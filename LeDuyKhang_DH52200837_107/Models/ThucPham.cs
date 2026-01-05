using System;
using System.Collections.Generic;

namespace LeDuyKhang_DH52200837_107.Models
{
    public partial class ThucPham
    {
        public string MaTp { get; set; } = null!;
        public string? TenTp { get; set; }
        public DateTime? NgaySx { get; set; }
        public DateTime? HanSd { get; set; }
        public int? SoLuong { get; set; }
        public int? DonGia { get; set; }
        public string? MaLoai { get; set; }
        public string? Hinh { get; set; }

        public virtual LoaiThucPham? MaLoaiNavigation { get; set; }
    }
}
