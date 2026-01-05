using Microsoft.AspNetCore.Mvc;
using Microsoft.AspNetCore.Mvc.Rendering;
using Microsoft.EntityFrameworkCore;
using LeDuyKhang_DH52200837_107.Models;
using System.IO;

namespace LeDuyKhang_DH52200837_107.Controllers
{
    public class ThucPhamController : Controller
    {
        public IActionResult Index()
        {
            using (var db = new QLThucPhamContext())
            {
                var data = db.ThucPhams.Include(t => t.MaLoaiNavigation).ToList();
                return View(data);
            }
        }

        public IActionResult Create()
        {
            using (var db = new QLThucPhamContext())
            {
                ViewData["MaLoai"] = new SelectList(db.LoaiThucPhams.ToList(), "MaLoai", "TenLoai");
                return View();
            }
        }

        [HttpPost]
        [ValidateAntiForgeryToken]
        public async Task<IActionResult> Create(ThucPham thucPham, IFormFile fileAnh)
        {
     
            using (var db = new QLThucPhamContext())
            {
                if (ModelState.IsValid)
                {
 
                    if (fileAnh != null)
                    {

                        string wwwRootPath = Path.Combine(Directory.GetCurrentDirectory(), "wwwroot");
                        string uploadPath = Path.Combine(wwwRootPath, "images");
                        if (!Directory.Exists(uploadPath)) Directory.CreateDirectory(uploadPath);

                        string fileName = Guid.NewGuid().ToString() + Path.GetExtension(fileAnh.FileName);
                        string filePath = Path.Combine(uploadPath, fileName);

                        using (var fileStream = new FileStream(filePath, FileMode.Create))
                        {
                            await fileAnh.CopyToAsync(fileStream);
                        }

                        thucPham.Hinh = fileName;
                    }

                    try
                    {
                        db.ThucPhams.Add(thucPham);
                        db.SaveChanges(); 
                        return RedirectToAction(nameof(Index));
                    }
                    catch
                    {
                        ModelState.AddModelError("", "Lỗi: Có thể trùng Mã TP.");
                    }
                }

                ViewData["MaLoai"] = new SelectList(db.LoaiThucPhams.ToList(), "MaLoai", "TenLoai", thucPham.MaLoai);
                return View(thucPham);
            }
        }

       
        public IActionResult Details(string id)
        {
            
            using (var db = new QLThucPhamContext())
            {
                if (id == null) return NotFound();
                var thucPham = db.ThucPhams
                    .Include(t => t.MaLoaiNavigation)
                    .FirstOrDefault(m => m.MaTp == id);

                if (thucPham == null) return NotFound();

                return View(thucPham);
            }
        }
    }
}