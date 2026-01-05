using System;
using System.Collections.Generic;
using Microsoft.EntityFrameworkCore;
using Microsoft.EntityFrameworkCore.Metadata;

namespace LeDuyKhang_DH52200837_107.Models
{
    public partial class QLThucPhamContext : DbContext
    {
        public QLThucPhamContext()
        {
        }

        public QLThucPhamContext(DbContextOptions<QLThucPhamContext> options)
            : base(options)
        {
        }

        public virtual DbSet<LoaiThucPham> LoaiThucPhams { get; set; } = null!;
        public virtual DbSet<ThucPham> ThucPhams { get; set; } = null!;

        protected override void OnConfiguring(DbContextOptionsBuilder optionsBuilder)
        {
            if (!optionsBuilder.IsConfigured)
            {
#warning To protect potentially sensitive information in your connection string, you should move it out of source code. You can avoid scaffolding the connection string by using the Name= syntax to read it from configuration - see https://go.microsoft.com/fwlink/?linkid=2131148. For more guidance on storing connection strings, see http://go.microsoft.com/fwlink/?LinkId=723263.
                optionsBuilder.UseSqlServer("Server=VINCENT\\SQLEXPRESS;Database=QLThucPham;Trusted_Connection=True;TrustServerCertificate=True");
            }
        }

        protected override void OnModelCreating(ModelBuilder modelBuilder)
        {
            modelBuilder.Entity<LoaiThucPham>(entity =>
            {
                entity.HasKey(e => e.MaLoai)
                    .HasName("PK__LoaiThuc__730A5759F5144AE9");

                entity.ToTable("LoaiThucPham");

                entity.Property(e => e.MaLoai)
                    .HasMaxLength(10)
                    .IsFixedLength();

                entity.Property(e => e.TenLoai).HasMaxLength(250);
            });

            modelBuilder.Entity<ThucPham>(entity =>
            {
                entity.HasKey(e => e.MaTp)
                    .HasName("PK__ThucPham__2725007D8708FF65");

                entity.ToTable("ThucPham");

                entity.Property(e => e.MaTp)
                    .HasMaxLength(10)
                    .HasColumnName("MaTP")
                    .IsFixedLength();

                entity.Property(e => e.HanSd)
                    .HasColumnType("datetime")
                    .HasColumnName("HanSD");

                entity.Property(e => e.Hinh).HasMaxLength(255);

                entity.Property(e => e.MaLoai)
                    .HasMaxLength(10)
                    .IsFixedLength();

                entity.Property(e => e.NgaySx)
                    .HasColumnType("datetime")
                    .HasColumnName("NgaySX");

                entity.Property(e => e.TenTp)
                    .HasMaxLength(250)
                    .HasColumnName("TenTP");

                entity.HasOne(d => d.MaLoaiNavigation)
                    .WithMany(p => p.ThucPhams)
                    .HasForeignKey(d => d.MaLoai)
                    .HasConstraintName("FK_ThucPham_LoaiThucPham");
            });

            OnModelCreatingPartial(modelBuilder);
        }

        partial void OnModelCreatingPartial(ModelBuilder modelBuilder);
    }
}
