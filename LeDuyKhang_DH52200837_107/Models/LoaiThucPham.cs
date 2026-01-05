using System;
using System.Collections.Generic;

namespace LeDuyKhang_DH52200837_107.Models
{
    public partial class LoaiThucPham
    {
        public LoaiThucPham()
        {
            ThucPhams = new HashSet<ThucPham>();
        }

        public string MaLoai { get; set; } = null!;
        public string? TenLoai { get; set; }

        public virtual ICollection<ThucPham> ThucPhams { get; set; }
    }
}
