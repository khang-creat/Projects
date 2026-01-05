using Buoi1.Models;
using Microsoft.AspNetCore.Mvc;

namespace Buoi1.Controllers
{
	public class LoaiHangHoaController : Controller
	{
		QLBHContext db=new QLBHContext();
		public IActionResult Index()
		{
			return View(db.Loaihanghoas);
		}
		[HttpGet]
		public ActionResult them()
		{
			return View();

		}
		[HttpPost]
		public ActionResult them(Loaihanghoa n)
		{
			db.Loaihanghoas.Add(n);
			db.SaveChanges();
			return RedirectToAction("Index");
		}
	}
}
